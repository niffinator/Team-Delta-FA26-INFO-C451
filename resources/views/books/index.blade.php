@extends('layouts.app')

@section('title', 'Books')

@section('content')

    <div class="container text-start mt-4">

        {{-- Page heading and authorized actions --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

            <h2 class="mb-0">Book Information</h2>

            @can('manage-books')
                <a href="{{ route('books.create') }}"
                   class="btn btn-primary">
                    Add a Book
                </a>
            @endcan

        </div>

        <p>
            Here you can browse our book collection
            to assist an inquisitive member.
        </p>

        {{-- Display book creation confirmation --}}
        @if (session('success'))

            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>

        @endif

        {{-- Display search validation errors --}}
        @if ($searchErrors->any())

            <div class="alert alert-danger" role="alert">

                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($searchErrors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- BOOK SEARCH --}}
        <section class="card mb-4"
                 aria-labelledby="book-search-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="book-search-heading">
                    Search for Books
                </h3>

                <form method="GET"
                      action="{{ route('books.index') }}">

                    <input type="hidden"
                           name="book_search_action"
                           value="1">

                    {{-- Search input --}}
                    <div class="mb-3">

                        <label for="book_search" class="form-label">
                            Book Information
                        </label>

                        <input
                            type="search"
                            class="form-control"
                            id="book_search"
                            name="book_search"
                            value="{{ $bookSearch }}"
                            maxlength="150"
                            placeholder="Enter book information"
                            required
                        >

                    </div>

                    {{-- Search filters --}}
                    <div class="row g-3 mb-3">

                        <div class="col-md-6">

                            <label for="book_field" class="form-label">
                                Search By
                            </label>

                            <select id="book_field"
                                    name="book_field"
                                    class="form-select">

                                <option value="title"
                                    @selected($bookField === 'title')>
                                    Title
                                </option>

                                <option value="author"
                                    @selected($bookField === 'author')>
                                    Author
                                </option>

                                <option value="isbn"
                                    @selected($bookField === 'isbn')>
                                    ISBN
                                </option>

                                <option value="genre"
                                    @selected($bookField === 'genre')>
                                    Genre
                                </option>

                                <option value="book_id"
                                    @selected($bookField === 'book_id')>
                                    Book ID
                                </option>

                                <option value="copy_id"
                                    @selected($bookField === 'copy_id')>
                                    Copy ID
                                </option>

                                <option value="call_number"
                                    @selected($bookField === 'call_number')>
                                    Call Number
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label for="copy_status" class="form-label">
                                Copy Status
                            </label>

                            <select id="copy_status"
                                    name="copy_status"
                                    class="form-select">

                                <option value=""
                                    @selected($copyStatus === '')>
                                    Any Status
                                </option>

                                <option value="available"
                                    @selected($copyStatus === 'available')>
                                    Available
                                </option>

                                <option value="checked_out"
                                    @selected($copyStatus === 'checked_out')>
                                    Checked Out
                                </option>

                            </select>

                        </div>

                    </div>

                    {{-- Search actions --}}
                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-primary">
                            Search Books
                        </button>

                        <a href="{{ route('books.index') }}"
                           class="btn btn-secondary">
                            Clear Search
                        </a>

                    </div>

                </form>

            </div>

        </section>

        {{-- BOOK SEARCH RESULTS --}}
        <section class="card mb-4"
                 aria-labelledby="book-results-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="book-results-heading">
                    Book Search Results
                </h3>

                @if ($bookCopies === null)

                    <div class="alert alert-info mb-0" role="status">

                        Enter book information above to search
                        the library's collection.

                    </div>

                @elseif ($bookCopies->isEmpty())

                    <div class="alert alert-info mb-3" role="status">

                        No book copies were found on this page.
                        Try another search or return to a previous page.

                    </div>

                @else

                    {{-- Identify the current search --}}
                    <p>
                        Search results for
                        <strong>{{ $bookSearch }}</strong>
                    </p>

                    {{-- Display the results table --}}
                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle">

                            <caption class="visually-hidden">
                                Matching book copies
                            </caption>

                            <thead class="table-light">

                                <tr>
                                    <th scope="col">Book ID</th>
                                    <th scope="col">Copy ID</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Author</th>
                                    <th scope="col">ISBN</th>
                                    <th scope="col">Genre</th>
                                    <th scope="col">Call Number</th>
                                    <th scope="col">Availability</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($bookCopies as $copy)

                                    <tr>

                                        <td>{{ $copy->book_id }}</td>

                                        <td>{{ $copy->copy_id }}</td>

                                        <td>{{ $copy->book->title }}</td>

                                        <td>{{ $copy->book->author }}</td>

                                        <td>{{ $copy->book->ISBN }}</td>

                                        <td>{{ $copy->book->genre }}</td>

                                        <td>{{ $copy->call_number }}</td>

                                        <td>

                                            @if ($copy->status === 'available')

                                                <span class="badge bg-success">
                                                    Available
                                                </span>

                                            @elseif ($copy->status === 'checked out')

                                                <span class="badge bg-secondary">
                                                    Checked Out
                                                </span>

                                            @else

                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($copy->status) }}
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

                {{-- Pagination controls --}}
                @if ($bookCopies !== null && $bookCopies->hasPages())

                    <div class="mt-3">

                        {{ $bookCopies->onEachSide(1)->links() }}

                    </div>

                @elseif ($bookCopies !== null && !$bookCopies->isEmpty())

                    <p class="small text-muted mb-0">
                        Showing {{ $bookCopies->total() }}
                        matching book copies
                    </p>

                @endif

            </div>

        </section>

    </div>

@endsection