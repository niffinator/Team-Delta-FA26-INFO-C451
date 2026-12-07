<?php

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Hold;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\HoldService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;

// Roll back database changes after each test
uses(DatabaseTransactions::class);

// Create a staff user with the specified role
function createDeleteBookTestUser(string $role = 'Librarian'): User
{
    return User::query()->forceCreate([
        'first_name' => 'Delete',
        'last_name' => 'Book Tester',
        'username' => 'delete_book_' . strtolower($role),
        'password' => 'test-password',
        'role' => $role,
    ]);
}

// Create a book and its first physical copy
function createDeleteBookTestBook(): array
{
    $book = Book::create([
        'ISBN' => '9780132350884',
        'title' => 'Delete Book Test',
        'author' => 'Test Author',
        'genre' => 'Testing',
    ]);

    $copy = BookCopy::create([
        'book_id' => $book->book_id,
        'call_number' => '005.1 TEST',
        'status' => 'available',
    ]);

    return [$book, $copy];
}

// Create a member for circulation history tests
function createDeleteBookTestMember(): Member
{
    return Member::create([
        'first_name' => 'Test',
        'last_name' => 'Member',
        'email' => 'delete-book-member@example.com',
        'phone' => '7655550100',
    ]);
}

// Create a checkout transaction for a physical copy
function createDeleteBookTestTransaction(
    User $user,
    Member $member,
    BookCopy $copy,
    bool $returned = false
): Transaction {
    $checkoutDate = now()->subDays(10);

    return Transaction::create([
        'user_id' => $user->user_id,
        'member_id' => $member->member_id,
        'copy_id' => $copy->copy_id,
        'checkout_date' => $checkoutDate,
        'due_date' => $checkoutDate->copy()->addDays(14),
        'return_date' => $returned ? now()->subDay() : null,
        'late_fee' => 0,
    ]);
}

// Create a hold with the requested status
function createDeleteBookTestHold(
    Member $member,
    Book $book,
    string $status = 'active'
): Hold {
    $hold = new Hold;

    $hold->member_id = $member->member_id;
    $hold->book_id = $book->book_id;
    $hold->hold_date = now();
    $hold->status = $status;

    $hold->save();

    return $hold;
}

test('a librarian can archive an eligible book', function () {
    $librarian = createDeleteBookTestUser();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas(
            'success',
            'Book archived successfully.'
        );

    // Verify that the book was archived rather than removed
    $this->assertSoftDeleted('books', [
        'book_id' => $book->book_id,
    ]);

    expect(Book::find($book->book_id))->toBeNull();

    expect(
        Book::withTrashed()->find($book->book_id)
    )->not->toBeNull();

    // Verify that the physical copy remains unchanged
    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'book_id' => $book->book_id,
        'status' => 'available',
    ]);
});

test('a circulation clerk cannot archive a book', function () {
    $clerk = createDeleteBookTestUser('Clerk');
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($clerk, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertForbidden();

    // Verify that authorization failure preserved the book
    $this->assertDatabaseHas('books', [
        'book_id' => $book->book_id,
        'deleted_at' => null,
    ]);
});

test('an unauthenticated user cannot archive a book', function () {
    [$book, $copy] = createDeleteBookTestBook();

    $this->delete(route('books.destroy', [
        'bookId' => $book->book_id,
    ]))
        ->assertRedirect(route('login'));

    $this->assertDatabaseHas('books', [
        'book_id' => $book->book_id,
        'deleted_at' => null,
    ]);
});

test('a book with an outstanding checkout cannot be archived', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $transaction = createDeleteBookTestTransaction(
        $librarian,
        $member,
        $copy
    );

    $copy->status = 'checked out';
    $copy->save();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('error');

    // Verify that neither the book nor checkout was changed
    $this->assertDatabaseHas('books', [
        'book_id' => $book->book_id,
        'deleted_at' => null,
    ]);

    $this->assertDatabaseHas('transactions', [
        'transaction_id' => $transaction->transaction_id,
        'copy_id' => $copy->copy_id,
        'return_date' => null,
    ]);

    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'status' => 'checked out',
    ]);
});

test('a book with an active hold cannot be archived', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $hold = createDeleteBookTestHold($member, $book);

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('error');

    // Verify that the book and active hold remain intact
    $this->assertDatabaseHas('books', [
        'book_id' => $book->book_id,
        'deleted_at' => null,
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $hold->hold_id,
        'status' => 'active',
    ]);
});

test('a book with completed checkout history can be archived', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $transaction = createDeleteBookTestTransaction(
        $librarian,
        $member,
        $copy,
        true
    );

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    // Verify that completed checkout history was preserved
    $this->assertSoftDeleted('books', [
        'book_id' => $book->book_id,
    ]);

    $this->assertDatabaseHas('transactions', [
        'transaction_id' => $transaction->transaction_id,
        'member_id' => $member->member_id,
        'copy_id' => $copy->copy_id,
    ]);

    expect(
        Transaction::find($transaction->transaction_id)->return_date
    )->not->toBeNull();
});

test('a book with historical holds can be archived', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $fulfilledHold = createDeleteBookTestHold(
        $member,
        $book,
        'fulfilled'
    );

    $cancelledHold = createDeleteBookTestHold(
        $member,
        $book,
        'cancelled'
    );

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    // Verify that historical holds retain their original relationships
    $this->assertSoftDeleted('books', [
        'book_id' => $book->book_id,
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $fulfilledHold->hold_id,
        'book_id' => $book->book_id,
        'status' => 'fulfilled',
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $cancelledHold->hold_id,
        'book_id' => $book->book_id,
        'status' => 'cancelled',
    ]);
});

test('an archived book is excluded from normal book queries', function () {
    $librarian = createDeleteBookTestUser();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertSessionHas('success');

    // Normal Eloquent queries must exclude archived books
    expect(Book::where('book_id', $book->book_id)->exists())
        ->toBeFalse();

    // Explicit historical queries must still locate the record
    expect(
        Book::withTrashed()
            ->where('book_id', $book->book_id)
            ->exists()
    )->toBeTrue();
});

test('an archived ISBN cannot be used to create another book', function () {
    $librarian = createDeleteBookTestUser();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertSessionHas('success');

    // Attempt to create another book with the archived ISBN
    $this->from(route('books.create'))
        ->post(route('books.store'), [
            'ISBN' => $book->ISBN,
            'title' => 'Duplicate Archived ISBN',
            'author' => 'Another Author',
            'genre' => 'Testing',
            'call_number' => '005.2 TEST',
        ])
        ->assertRedirect(route('books.create'))
        ->assertSessionHasErrors(['ISBN']);

    // Verify that the original record remains the only matching ISBN
    expect(
        Book::withTrashed()
            ->where('ISBN', $book->ISBN)
            ->count()
    )->toBe(1);

    expect(BookCopy::where('book_id', $book->book_id)->count())
        ->toBe(1);
});

test('an archived book cannot be archived a second time', function () {
    $librarian = createDeleteBookTestUser();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web');

    $this->delete(route('books.destroy', [
        'bookId' => $book->book_id,
    ]))
        ->assertSessionHas('success');

    // Archived books are excluded from the deletion service lookup
    $this->delete(route('books.destroy', [
        'bookId' => $book->book_id,
    ]))
        ->assertNotFound();

    $this->assertSoftDeleted('books', [
        'book_id' => $book->book_id,
    ]);
});

test('an archived book cannot receive a new hold', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertSessionHas('success');

    // The hold service must reject archived books
    expect(fn () => app(HoldService::class)->placeHold(
        $member->member_id,
        $book->book_id
    ))->toThrow(ValidationException::class);

    expect(
        Hold::where('book_id', $book->book_id)->count()
    )->toBe(0);
});

test('an archived book cannot be checked out', function () {
    $librarian = createDeleteBookTestUser();
    $member = createDeleteBookTestMember();
    [$book, $copy] = createDeleteBookTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('books.destroy', [
            'bookId' => $book->book_id,
        ]))
        ->assertSessionHas('success');

    // The checkout service must reject copies of archived books
    expect(fn () => app(CheckoutService::class)->checkout(
        $librarian,
        $member->member_id,
        $copy->copy_id
    ))->toThrow(ValidationException::class);

    // Verify that the rejected checkout created no transaction
    expect(
        Transaction::where('copy_id', $copy->copy_id)->count()
    )->toBe(0);

    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'status' => 'available',
    ]);
});
