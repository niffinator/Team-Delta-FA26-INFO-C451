@extends('layouts.app')

@section('title', 'Checkout Book')

@section('content')

    <div class="container text-start mt-4">

        <h2 class="mb-4">Check Out a Book</h2>

        <p>
            Search for and select the member and book copy to be checked out.
            Checkout and due dates are assigned when checkout is completed.
        </p>

        {{-- Display successful checkout confirmation --}}
        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Display validation or checkout errors --}}
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Unable to process checkout</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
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

        {{-- MEMBER SEARCH --}}
        <section class="card mb-4" aria-labelledby="member-search-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="member-search-heading">
                    Search for Member
                </h3>

                <form method="GET" action="{{ route('checkout.index') }}">

                    <div class="mb-3">

                        <label for="member_search" class="form-label">
                            Member Information
                        </label>

                        <input
                            type="search"
                            class="form-control"
                            id="member_search"
                            name="member_search"
                            value="{{ $memberSearch }}"
                            maxlength="150"
                            placeholder="Enter Member ID or name"
                            required
                        >

                    </div>

                    {{-- Preserve existing book searches and selected records --}}
                    <input type="hidden" name="book_search" value="{{ $bookSearch }}">
                    <input type="hidden" name="book_field" value="{{ $bookField }}">
                    <input type="hidden" name="copy_status" value="{{ $copyStatus }}">
                    <input type="hidden" name="selected_member_id" value="{{ $selectedMember?->member_id }}">
                    <input type="hidden" name="selected_copy_id" value="{{ $selectedCopy?->copy_id }}">

                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-primary">
                            Search Members
                        </button>

                        <a
                            href="{{ route('checkout.index') }}"
                            class="btn btn-secondary"
                        >
                            New Checkout Transaction
                        </a>

                    </div>

                </form>

            </div>

        </section>

        {{-- MEMBER SEARCH RESULTS --}}
        @if ($members !== null)

            <section class="card mb-4" aria-labelledby="member-results-heading">

                <div class="card-body">

                    <h3 class="h5 card-title" id="member-results-heading">
                        Member Search Results
                    </h3>

                    @if ($members->isEmpty())

                        <p class="alert alert-info mb-0" role="status">
                            No members could be found.
                            Try another name or ID.
                        </p>

                    @else

                        <div class="table-responsive">

                            <table class="table table-striped table-hover align-middle">

                                <caption>
                                    Members matching the search criteria
                                </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Member ID</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($members as $member)

                                        <tr>

                                            <td>{{ $member->member_id }}</td>
                                            <td>{{ $member->first_name }}</td>
                                            <td>{{ $member->last_name }}</td>
                                            <td>{{ $member->email }}</td>
                                            <td>{{ $member->phone }}</td>

                                            <td>

                                                @if ($selectedMember?->member_id === $member->member_id)

                                                    <span class="badge bg-success">
                                                        Selected
                                                    </span>

                                                @else

                                                    <a
                                                        href="{{ route('checkout.index', array_merge($searchState, ['selected_member_id' => $member->member_id])) }}"
                                                        class="btn btn-sm btn-outline-primary"
                                                    >
                                                        Select Member
                                                    </a>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        {{-- Member result pagination --}}
                        @if ($members->previousPageUrl() || $members->hasMorePages())

                            <nav
                                aria-label="Member results"
                                class="d-flex gap-3 align-items-center"
                            >

                                @if ($members->previousPageUrl())
                                    <a href="{{ $members->previousPageUrl() }}">
                                        Previous
                                    </a>
                                @endif

                                <span>
                                    Page {{ $members->currentPage() }}
                                </span>

                                @if ($members->hasMorePages())
                                    <a href="{{ $members->nextPageUrl() }}">
                                        Next
                                    </a>
                                @endif

                            </nav>

                        @endif

                    @endif

                </div>

            </section>

        @endif

        {{-- SELECTED MEMBER --}}
        @if ($selectedMember)

            <section class="card mb-4" aria-labelledby="selected-member-heading">

                <div class="card-header">

                    <h3 class="h5 mb-0" id="selected-member-heading">
                        Selected Member
                    </h3>

                </div>

                <div class="card-body">

                    <dl class="row mb-0">

                        <dt class="col-sm-3">Member ID</dt>
                        <dd class="col-sm-9">
                            {{ $selectedMember->member_id }}
                        </dd>

                        <dt class="col-sm-3">Member Name</dt>
                        <dd class="col-sm-9">
                            {{ $selectedMember->first_name }}
                            {{ $selectedMember->last_name }}
                        </dd>

                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9">
                            {{ $selectedMember->email }}
                        </dd>

                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9">
                            {{ $selectedMember->phone }}
                        </dd>

                    </dl>

                </div>

            </section>

        @endif

        {{-- BOOK SEARCH --}}
        <section class="card mb-4" aria-labelledby="book-search-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="book-search-heading">
                    Find a Book Copy
                </h3>

                <form method="GET" action="{{ route('checkout.index') }}">

                    <input type="hidden" name="book_search_action" value="1">

                    <div class="row g-3 mb-3">

                        <div class="col-md-3">

                            <label for="book_field" class="form-label">
                                Search By
                            </label>

                            <select
                                id="book_field"
                                name="book_field"
                                class="form-select"
                            >

                                <option value="title" @selected($bookField === 'title')>
                                    Title
                                </option>

                                <option value="author" @selected($bookField === 'author')>
                                    Author
                                </option>

                                <option value="isbn" @selected($bookField === 'isbn')>
                                    ISBN
                                </option>

                                <option value="genre" @selected($bookField === 'genre')>
                                    Genre
                                </option>

                                <option value="book_id" @selected($bookField === 'book_id')>
                                    Book ID
                                </option>

                                <option value="copy_id" @selected($bookField === 'copy_id')>
                                    Copy ID
                                </option>

                                <option value="call_number" @selected($bookField === 'call_number')>
                                    Call Number
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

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

                        {{-- BOOK STATUS FILTER --}}
                        <div class="col-md-3">

                            <label for="copy_status" class="form-label">
                                Copy Status
                            </label>

                            <select
                                id="copy_status"
                                name="copy_status"
                                class="form-select"
                            >

                                <option value="" @selected($copyStatus === '')>
                                    Any Status
                                </option>

                                <option value="available" @selected($copyStatus === 'available')>
                                    Available
                                </option>

                                <option value="checked_out" @selected($copyStatus === 'checked_out')>
                                    Checked Out
                                </option>

                            </select>

                        </div>

                    </div>

                    {{-- Preserve the existing member search and selections --}}
                    <input type="hidden" name="member_search" value="{{ $memberSearch }}">
                    <input type="hidden" name="selected_member_id" value="{{ $selectedMember?->member_id }}">
                    <input type="hidden" name="selected_copy_id" value="{{ $selectedCopy?->copy_id }}">

                    <button type="submit" class="btn btn-primary">
                        Search for Books
                    </button>

                </form>

            </div>

        </section>

        {{-- BOOK COPY SEARCH RESULTS --}}
        @if ($bookCopies !== null)

            <section class="card mb-4" aria-labelledby="book-results-heading">

                <div class="card-body">

                    <h3 class="h5 card-title" id="book-results-heading">
                        Book Copy Search Results
                    </h3>

                    @if ($bookCopies->isEmpty())

                        <p class="alert alert-info mb-0" role="status">
                            No matching book copies were found.
                            Try another search term or change the status filter.
                        </p>

                    @else

                        <div class="table-responsive">

                            <table class="table table-striped table-hover align-middle">

                                <caption>
                                    Book copies matching the search criteria
                                </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Book Information</th>
                                        <th scope="col">Copy Information</th>
                                        <th scope="col">Availability</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($bookCopies as $copy)

                                        <tr>

                                            <td>

                                                <strong>
                                                    {{ $copy->book->title }}
                                                </strong>

                                                <div class="small">
                                                    Author: {{ $copy->book->author }}
                                                </div>

                                                <div class="small">
                                                    ISBN: {{ $copy->book->ISBN }}
                                                </div>

                                                <div class="small">
                                                    Genre: {{ $copy->book->genre }}
                                                </div>

                                                <div class="small">
                                                    Book ID: {{ $copy->book_id }}
                                                </div>

                                            </td>

                                            <td>

                                                <div>
                                                    Copy ID: {{ $copy->copy_id }}
                                                </div>

                                                <div>
                                                    Call Number: {{ $copy->call_number }}
                                                </div>

                                            </td>

                                            <td>

                                                @if ($copy->status === 'available')

                                                    <span class="badge bg-success">
                                                        Available
                                                    </span>

                                                @else

                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($copy->status) }}
                                                    </span>

                                                @endif

                                            </td>

                                            <td>

                                                {{-- Unavailable copies cannot be selected --}}
                                                @if ($copy->status !== 'available')

                                                    <span class="badge bg-secondary">
                                                        Unavailable
                                                    </span>

                                                @elseif ($selectedCopy?->copy_id === $copy->copy_id)

                                                    <span class="badge bg-success">
                                                        Selected
                                                    </span>

                                                @else

                                                    <a
                                                        href="{{ route('checkout.index', array_merge($searchState, ['selected_copy_id' => $copy->copy_id])) }}"
                                                        class="btn btn-sm btn-outline-primary"
                                                    >
                                                        Select Copy
                                                    </a>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        {{-- Book copy result pagination --}}
                        @if ($bookCopies->previousPageUrl() || $bookCopies->hasMorePages())

                            <nav
                                aria-label="Book copy result pages"
                                class="d-flex gap-3 align-items-center"
                            >

                                @if ($bookCopies->previousPageUrl())
                                    <a href="{{ $bookCopies->previousPageUrl() }}">
                                        Previous
                                    </a>
                                @endif

                                <span>
                                    Page {{ $bookCopies->currentPage() }}
                                </span>

                                @if ($bookCopies->hasMorePages())
                                    <a href="{{ $bookCopies->nextPageUrl() }}">
                                        Next
                                    </a>
                                @endif

                            </nav>

                        @endif

                    @endif

                </div>

            </section>

        @endif

        {{-- SELECTED BOOK COPY --}}
        @if ($selectedCopy)

            <section class="card mb-4" aria-labelledby="selected-copy-heading">

                <div class="card-header">

                    <h3 class="h5 mb-0" id="selected-copy-heading">
                        Selected Book Copy
                    </h3>

                </div>

                <div class="card-body">

                    <dl class="row mb-0">

                        <dt class="col-sm-3">Book Title</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->book->title }}
                        </dd>

                        <dt class="col-sm-3">Author</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->book->author }}
                        </dd>

                        <dt class="col-sm-3">ISBN</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->book->ISBN }}
                        </dd>

                        <dt class="col-sm-3">Book ID</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->book_id }}
                        </dd>

                        <dt class="col-sm-3">Copy ID</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->copy_id }}
                        </dd>

                        <dt class="col-sm-3">Call Number</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->call_number }}
                        </dd>

                        <dt class="col-sm-3">Availability</dt>
                        <dd class="col-sm-9">

                            @if ($selectedCopy->status === 'available')

                                <span class="badge bg-success">
                                    Available
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ ucfirst($selectedCopy->status) }}
                                </span>

                            @endif

                        </dd>

                    </dl>

                </div>

            </section>

        @endif

        {{-- REVIEW AND CHECK OUT --}}
        <section class="card mb-4" aria-labelledby="checkout-review-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="checkout-review-heading">
                    Review and Check Out
                </h3>

                @if (!$selectedMember || !$selectedCopy)

                    <div class="alert alert-info mb-0" role="status">

                        @if (!$selectedMember)
                            <div>Select a member from the search results.</div>
                        @endif

                        @if (!$selectedCopy)
                            <div>Select an available book copy from the search results.</div>
                        @endif

                    </div>

                @elseif ($selectedCopy->status === 'available')

                    <p>
                        Confirm the selected member and book copy
                        before completing the checkout transaction.
                    </p>

                    <dl class="row">

                        <dt class="col-sm-3">Member</dt>
                        <dd class="col-sm-9">
                            {{ $selectedMember->first_name }}
                            {{ $selectedMember->last_name }}
                            (ID: {{ $selectedMember->member_id }})
                        </dd>

                        <dt class="col-sm-3">Book</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->book->title }}
                        </dd>

                        <dt class="col-sm-3">Copy ID</dt>
                        <dd class="col-sm-9">
                            {{ $selectedCopy->copy_id }}
                        </dd>

                    </dl>

                    <p class="text-muted small">
                        Availability and hold priority will be checked again
                        when you submit the checkout.
                        Checkout and due dates are calculated automatically.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('checkout.store') }}"
                        onsubmit="return confirm('Check out the selected book for this member?')"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="member_id"
                            value="{{ $selectedMember->member_id }}"
                        >

                        <input
                            type="hidden"
                            name="copy_id"
                            value="{{ $selectedCopy->copy_id }}"
                        >

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary">
                                Confirm Checkout
                            </button>

                            <a
                                href="{{ route('checkout.index') }}"
                                class="btn btn-secondary"
                            >
                                Clear Selection
                            </a>

                        </div>

                    </form>

                @else

                    <div class="alert alert-warning mb-0" role="alert">
                        The selected copy is no longer available.
                        Select another available copy.
                    </div>

                @endif

            </div>

        </section>

        {{-- COMPLETED CHECKOUT TRANSACTION --}}
        @if (session('success') && $checkoutTransaction)

            <section class="card mb-4" aria-labelledby="completed-checkout-heading">

                <div class="card-header">

                    <h3 class="h5 mb-0" id="completed-checkout-heading">
                        Completed Checkout
                    </h3>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped align-middle">

                            <caption>
                                Most recent completed checkout transaction
                            </caption>

                            <thead>

                                <tr>
                                    <th scope="col">Transaction ID</th>
                                    <th scope="col">Book</th>
                                    <th scope="col">Copy ID</th>
                                    <th scope="col">Member</th>
                                    <th scope="col">Checkout Date</th>
                                    <th scope="col">Due Date</th>
                                    <th scope="col">Processed By</th>
                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>
                                        {{ $checkoutTransaction->transaction_id }}
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->bookCopy->book->title }}
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->copy_id }}
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->member->first_name }}
                                        {{ $checkoutTransaction->member->last_name }}

                                        <div class="small text-muted">
                                            ID: {{ $checkoutTransaction->member_id }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->checkout_date->format('M j, Y') }}
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->due_date->format('M j, Y') }}
                                    </td>

                                    <td>
                                        {{ $checkoutTransaction->user->username }}
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        @endif

        {{-- NAVIGATION --}}
        <div class="d-flex flex-wrap gap-2 mb-4">

            <a
                href="{{ route('returns.index') }}"
                class="btn btn-outline-primary"
            >
                Return Books
            </a>

            <a
                href="{{ route('holds.index') }}"
                class="btn btn-outline-secondary"
            >
                Book Holds
            </a>

            <a
                href="{{ route('home') }}"
                class="btn btn-outline-secondary"
            >
                Home
            </a>

        </div>

    </div>

@endsection