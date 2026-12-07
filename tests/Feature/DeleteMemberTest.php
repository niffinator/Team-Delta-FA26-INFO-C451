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
function createDeleteMemberTestUser(string $role = 'Librarian'): User
{
    return User::query()->forceCreate([
        'first_name' => 'Delete',
        'last_name' => 'Member Tester',
        'username' => 'delete_member_' . strtolower($role),
        'password' => 'test-password',
        'role' => $role,
    ]);
}

// Create a member for deletion tests
function createDeleteMemberTestMember(): Member
{
    return Member::create([
        'first_name' => 'Test',
        'last_name' => 'Member',
        'email' => 'delete-member-test@example.com',
        'phone' => '7655550200',
    ]);
}

// Create a book and an available physical copy
function createDeleteMemberTestBook(): array
{
    $book = Book::create([
        'ISBN' => '9780137081073',
        'title' => 'Member Deletion Test Book',
        'author' => 'Test Author',
        'genre' => 'Testing',
    ]);

    $copy = BookCopy::create([
        'book_id' => $book->book_id,
        'call_number' => '005.2 TEST',
        'status' => 'available',
    ]);

    return [$book, $copy];
}

// Create an active or completed checkout transaction
function createDeleteMemberTestTransaction(
    User $user,
    Member $member,
    BookCopy $copy,
    bool $returned = false,
    float $lateFee = 0
): Transaction {
    $checkoutDate = now()->subDays(20);

    return Transaction::create([
        'user_id' => $user->user_id,
        'member_id' => $member->member_id,
        'copy_id' => $copy->copy_id,
        'checkout_date' => $checkoutDate,
        'due_date' => $checkoutDate->copy()->addDays(14),
        'return_date' => $returned ? now()->subDay() : null,
        'returned_by_user_id' => $returned ? $user->user_id : null,
        'late_fee' => $lateFee,
    ]);
}

// Create a hold with the specified status
function createDeleteMemberTestHold(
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

test('a librarian can archive an eligible member', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas(
            'success',
            'Member archived successfully.'
        );

    // Verify that the member was archived rather than removed
    $this->assertSoftDeleted('members', [
        'member_id' => $member->member_id,
    ]);

    expect(Member::find($member->member_id))->toBeNull();

    expect(
        Member::withTrashed()->find($member->member_id)
    )->not->toBeNull();
});

test('a circulation clerk cannot archive a member', function () {
    $clerk = createDeleteMemberTestUser('Clerk');
    $member = createDeleteMemberTestMember();

    $this->actingAs($clerk, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertForbidden();

    // Verify that authorization failure preserved the member
    $this->assertDatabaseHas('members', [
        'member_id' => $member->member_id,
        'deleted_at' => null,
    ]);
});

test('an unauthenticated user cannot archive a member', function () {
    $member = createDeleteMemberTestMember();

    $this->delete(route('members.destroy', [
        'memberId' => $member->member_id,
    ]))
        ->assertRedirect(route('login'));

    $this->assertDatabaseHas('members', [
        'member_id' => $member->member_id,
        'deleted_at' => null,
    ]);
});

test('a member with an outstanding checkout cannot be archived', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    $transaction = createDeleteMemberTestTransaction(
        $librarian,
        $member,
        $copy
    );

    $copy->status = 'checked out';
    $copy->save();

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas(
            'error',
            'This member cannot be archived because they have one or more books checked out.'
        );

    // Verify that the member remains active
    $this->assertDatabaseHas('members', [
        'member_id' => $member->member_id,
        'deleted_at' => null,
    ]);

    // Verify that the outstanding checkout remains intact
    $this->assertDatabaseHas('transactions', [
        'transaction_id' => $transaction->transaction_id,
        'member_id' => $member->member_id,
        'copy_id' => $copy->copy_id,
        'return_date' => null,
    ]);

    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'status' => 'checked out',
    ]);
});

test('a member with an active hold cannot be archived', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    $hold = createDeleteMemberTestHold($member, $book);

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas(
            'error',
            'This member cannot be archived because they have one or more active holds.'
        );

    // Verify that the member and active hold remain intact
    $this->assertDatabaseHas('members', [
        'member_id' => $member->member_id,
        'deleted_at' => null,
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $hold->hold_id,
        'member_id' => $member->member_id,
        'status' => 'active',
    ]);
});

test('a member with positive recorded late fees cannot be archived', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    // Create a completed checkout with a recorded late fee
    $transaction = createDeleteMemberTestTransaction(
        $librarian,
        $member,
        $copy,
        true,
        0.25
    );

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas(
            'error',
            'This member cannot be archived because they have recorded late fees greater than zero.'
        );

    // Verify that the member is still active
    $this->assertDatabaseHas('members', [
        'member_id' => $member->member_id,
        'deleted_at' => null,
    ]);

    // Verify that the original late fee remains unchanged
    $this->assertDatabaseHas('transactions', [
        'transaction_id' => $transaction->transaction_id,
        'member_id' => $member->member_id,
        'late_fee' => 0.25,
    ]);
});

test('a member with completed checkout history and zero fees can be archived', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    $transaction = createDeleteMemberTestTransaction(
        $librarian,
        $member,
        $copy,
        true,
        0
    );

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas('success');

    // Verify that the member is archived
    $this->assertSoftDeleted('members', [
        'member_id' => $member->member_id,
    ]);

    // Preserve the checkout employee and return employee
    $this->assertDatabaseHas('transactions', [
        'transaction_id' => $transaction->transaction_id,
        'member_id' => $member->member_id,
        'copy_id' => $copy->copy_id,
        'user_id' => $librarian->user_id,
        'returned_by_user_id' => $librarian->user_id,
        'late_fee' => 0,
    ]);

    expect(
        Transaction::find($transaction->transaction_id)->return_date
    )->not->toBeNull();

    // Verify that the physical copy was preserved
    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'book_id' => $book->book_id,
        'status' => 'available',
    ]);
});

test('a member with historical holds can be archived', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();

    [$firstBook, $firstCopy] = createDeleteMemberTestBook();

    $secondBook = Book::create([
        'ISBN' => '9780132350884',
        'title' => 'Second Hold History Book',
        'author' => 'Test Author',
        'genre' => 'Testing',
    ]);

    $fulfilledHold = createDeleteMemberTestHold(
        $member,
        $firstBook,
        'fulfilled'
    );

    $cancelledHold = createDeleteMemberTestHold(
        $member,
        $secondBook,
        'cancelled'
    );

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertRedirect(route('members.index'))
        ->assertSessionHas('success');

    // Verify that historical holds retain their original member
    $this->assertSoftDeleted('members', [
        'member_id' => $member->member_id,
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $fulfilledHold->hold_id,
        'member_id' => $member->member_id,
        'book_id' => $firstBook->book_id,
        'status' => 'fulfilled',
    ]);

    $this->assertDatabaseHas('holds', [
        'hold_id' => $cancelledHold->hold_id,
        'member_id' => $member->member_id,
        'book_id' => $secondBook->book_id,
        'status' => 'cancelled',
    ]);
});

test('an archived member is excluded from normal member queries', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertSessionHas('success');

    // Normal Eloquent queries must exclude archived members
    expect(
        Member::where('member_id', $member->member_id)->exists()
    )->toBeFalse();

    // Explicit historical queries must still locate the member
    expect(
        Member::withTrashed()
            ->where('member_id', $member->member_id)
            ->exists()
    )->toBeTrue();

    // Verify that active member searches return no matching records
    $this->get(route('members.index', [
        'search' => $member->email,
    ]))
        ->assertOk()
        ->assertSee('No members found.');
});

test('an archived member cannot be archived a second time', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();

    $this->actingAs($librarian, 'web');

    $this->delete(route('members.destroy', [
        'memberId' => $member->member_id,
    ]))
        ->assertSessionHas('success');

    // The service must not locate already archived members
    $this->delete(route('members.destroy', [
        'memberId' => $member->member_id,
    ]))
        ->assertNotFound();

    $this->assertSoftDeleted('members', [
        'member_id' => $member->member_id,
    ]);
});

test('an archived member cannot check out a book', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertSessionHas('success');

    // CheckoutService must reject archived members
    expect(fn () => app(CheckoutService::class)->checkout(
        $librarian,
        $member->member_id,
        $copy->copy_id
    ))->toThrow(ValidationException::class);

    // No checkout transaction should have been created
    expect(
        Transaction::where('member_id', $member->member_id)->count()
    )->toBe(0);

    $this->assertDatabaseHas('book_copies', [
        'copy_id' => $copy->copy_id,
        'status' => 'available',
    ]);
});

test('an archived member cannot place a new hold', function () {
    $librarian = createDeleteMemberTestUser();
    $member = createDeleteMemberTestMember();
    [$book, $copy] = createDeleteMemberTestBook();

    $this->actingAs($librarian, 'web')
        ->delete(route('members.destroy', [
            'memberId' => $member->member_id,
        ]))
        ->assertSessionHas('success');

    // HoldService must reject archived members
    expect(fn () => app(HoldService::class)->placeHold(
        $member->member_id,
        $book->book_id
    ))->toThrow(ValidationException::class);

    // Verify that no hold was created
    expect(
        Hold::where('member_id', $member->member_id)->count()
    )->toBe(0);

    $this->assertSoftDeleted('members', [
        'member_id' => $member->member_id,
    ]);
});
