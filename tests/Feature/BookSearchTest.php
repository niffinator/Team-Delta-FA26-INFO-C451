<?php

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

// Roll back database changes after each test
uses(DatabaseTransactions::class);

// Create a library staff account with the requested role
function createBookSearchTestUser(string $role = 'Clerk'): User
{
    return User::query()->forceCreate([
        'first_name' => 'Book Search',
        'last_name' => 'Tester',
        'username' => 'book_search_' . strtolower($role),
        'password' => 'test-password',
        'role' => $role,
    ]);
}

// Create one book with physical copies in the requested statuses
function createBookSearchTestBook(
    string $isbn = '9780132350884',
    string $title = 'Clean Code',
    string $author = 'Robert C. Martin',
    string $genre = 'Programming',
    array $statuses = ['available', 'checked out']
): array {
    $book = Book::create([
        'ISBN' => $isbn,
        'title' => $title,
        'author' => $author,
        'genre' => $genre,
    ]);

    $copies = [];

    foreach ($statuses as $index => $status) {
        $copies[] = BookCopy::create([
            'book_id' => $book->book_id,
            'call_number' => '005.1 SEARCH ' . ($index + 1),
            'status' => $status,
        ]);
    }

    return [$book, $copies];
}

// Submit the same query parameters used by the Books search form
function bookSearchTestQuery(array $overrides = []): array
{
    return array_merge([
        'book_search_action' => '1',
        'book_field' => 'title',
        'book_search' => 'Clean Code',
    ], $overrides);
}

test('guests must log in before searching books', function () {
    $this->get(route('books.index', bookSearchTestQuery()))
        ->assertRedirect(route('login'));
});

test('clerks and librarians can open the book search page', function (string $role) {
    $staff = createBookSearchTestUser($role);

    $this->actingAs($staff, 'web')
        ->get(route('books.index'))
        ->assertOk()
        ->assertViewIs('books.index')
        ->assertViewHas('bookCopies', null);
})->with(['Clerk', 'Librarian']);

test('a title search shows every matching physical copy and excludes other titles', function () {
    $clerk = createBookSearchTestUser();
    [$book, $copies] = createBookSearchTestBook();
    createBookSearchTestBook('9780201633610', 'Design Patterns', 'Erich Gamma', 'Programming', ['available']);

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery(['book_search' => '  Clean Code  '])))
        ->assertOk()
        ->assertViewHas('bookSearch', 'Clean Code')
        ->assertViewHas('bookCopies', function ($results) use ($book, $copies) {
            return $results->count() === 2
                && $results->getCollection()->pluck('copy_id')->sort()->values()->all()
                    === collect($copies)->pluck('copy_id')->sort()->values()->all()
                && $results->every(fn ($copy) => $copy->book_id === $book->book_id);
        });
});

test('book search supports each implemented searchable field', function (string $field, string $term) {
    $clerk = createBookSearchTestUser();
    [$book, $copies] = createBookSearchTestBook();
    createBookSearchTestBook('9780201633610', 'Design Patterns', 'Erich Gamma', 'Software Engineering', ['available']);

    $term = match ($term) {
        '{book_id}' => (string) $book->book_id,
        '{copy_id}' => (string) $copies[0]->copy_id,
        default => $term,
    };

    $expectedCount = $field === 'copy_id' ? 1 : 2;

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery([
            'book_field' => $field,
            'book_search' => $term,
        ])))
        ->assertOk()
        ->assertViewHas('bookCopies', function ($results) use ($book, $expectedCount) {
            return $results->count() === $expectedCount
                && $results->every(fn ($copy) => $copy->book_id === $book->book_id);
        });
})->with([
    ['title', 'Clean'],
    ['author', 'Robert'],
    ['isbn', '9780132350884'],
    ['genre', 'Programming'],
    ['book_id', '{book_id}'],
    ['copy_id', '{copy_id}'],
    ['call_number', '005.1 SEARCH'],
]);

test('availability filtering returns only copies with the requested status', function (string $filter, string $expectedStatus) {
    $clerk = createBookSearchTestUser();
    [, $copies] = createBookSearchTestBook();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery(['copy_status' => $filter])))
        ->assertOk()
        ->assertViewHas('copyStatus', $filter)
        ->assertViewHas('bookCopies', function ($results) use ($copies, $expectedStatus) {
            return $results->count() === 1
                && $results->first()->status === $expectedStatus
                && collect($copies)->contains(fn ($copy) => $copy->copy_id === $results->first()->copy_id);
        });
})->with([
    ['available', 'available'],
    ['checked_out', 'checked out'],
]);

test('a search with no matches displays the no-results message', function () {
    $clerk = createBookSearchTestUser();
    createBookSearchTestBook();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery(['book_search' => 'Not In Catalog'])))
        ->assertOk()
        ->assertSee('No matching book copies were found.')
        ->assertViewHas('bookCopies', fn ($results) => $results->isEmpty());
});

test('an empty submitted search displays a validation message without querying copies', function () {
    $clerk = createBookSearchTestUser();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery(['book_search' => '   '])))
        ->assertOk()
        ->assertSee('Please enter book information before searching.')
        ->assertViewHas('bookCopies', null);
});

test('book and copy IDs reject nonnumeric search terms', function (string $field) {
    $clerk = createBookSearchTestUser();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery([
            'book_field' => $field,
            'book_search' => 'ABC123',
        ])))
        ->assertOk()
        ->assertSee('Enter a number when searching by Book ID or Book Copy ID.')
        ->assertViewHas('bookCopies', null);
})->with(['book_id', 'copy_id']);

test('invalid search fields and statuses do not execute a search', function (array $overrides) {
    $clerk = createBookSearchTestUser();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery($overrides)))
        ->assertOk()
        ->assertViewHas('bookCopies', null)
        ->assertViewHas('searchErrors', fn ($errors) => $errors->any());
})->with([
    [['book_field' => 'password']],
    [['copy_status' => 'missing']],
    [['copy_page' => '0']],
]);

test('archived titles and their physical copies are excluded from searches', function () {
    $clerk = createBookSearchTestUser();
    [$book] = createBookSearchTestBook();
    $book->delete();

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery()))
        ->assertOk()
        ->assertViewHas('bookCopies', fn ($results) => $results->isEmpty());
});

test('book searches paginate physical copies ten at a time', function () {
    $clerk = createBookSearchTestUser();
    createBookSearchTestBook(statuses: array_fill(0, 12, 'available'));

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery()))
        ->assertOk()
        ->assertViewHas('bookCopies', fn ($results) => $results->count() === 10 && $results->hasMorePages());

    $this->actingAs($clerk, 'web')
        ->get(route('books.index', bookSearchTestQuery(['copy_page' => 2])))
        ->assertOk()
        ->assertViewHas('bookCopies', fn ($results) => $results->count() === 2 && !$results->hasMorePages());
});
