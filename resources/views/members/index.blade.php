@extends('layouts.app')

@section('title', 'Members')

@section('content')

    <div class="container text-start mt-4">

        {{-- Page heading and authorized actions --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

            <h2 class="mb-0">Member Information</h2>

            @can('manage-members')

                <a href="{{ route('members.create') }}"
                   class="btn btn-primary">
                    Add a Member
                </a>

            @endcan

        </div>

        <p>
            Search for and view information about
            registered library members.
        </p>

        {{-- Display successful member operations --}}
        @if (session('success'))

            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>

        @endif

        {{-- Display unsuccessful member operations --}}
        @if (session('error'))

            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>

        @endif

        {{-- MEMBER SEARCH --}}
        <section class="card mb-4"
                 aria-labelledby="member-search-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="member-search-heading">
                    Search for Members
                </h3>

                <form method="GET"
                      action="{{ route('members.index') }}">

                    <div class="mb-3">

                        <label for="search" class="form-label">
                            Member Information
                        </label>

                        <input
                            type="search"
                            class="form-control"
                            id="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Enter Member ID, name, email, or phone"
                            required
                        >

                    </div>

                    {{-- Search actions --}}
                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-primary">
                            Search Members
                        </button>

                        <a href="{{ route('members.index') }}"
                           class="btn btn-secondary">
                            Clear Search
                        </a>

                    </div>

                </form>

            </div>

        </section>

        {{-- MEMBER SEARCH RESULTS --}}
        <section class="card mb-4"
                 aria-labelledby="member-results-heading">

            <div class="card-body">

                <h3 class="h5 card-title" id="member-results-heading">
                    Member Search Results
                </h3>

                {{-- Identify the current search --}}
                <p>

                    @if ($search !== '')

                        Search results for
                        <strong>{{ $search }}</strong>

                    @else

                        All registered members

                    @endif

                </p>

                @if ($members->isEmpty())

                    <div class="alert alert-info mb-3" role="status">

                        No members were found on this page.
                        Try another search or return to a previous page.

                    </div>

                @else

                    {{-- Display the results table --}}
                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle">

                            <caption class="visually-hidden">
                                Library member search results
                            </caption>

                            <thead class="table-light">

                                <tr>
                                    <th scope="col">Member ID</th>
                                    <th scope="col">First Name</th>
                                    <th scope="col">Last Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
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

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

                {{-- Pagination controls --}}
                @if ($members->hasPages())

                    <div class="mt-3">

                        {{ $members->onEachSide(1)->links() }}

                    </div>

                @elseif (!$members->isEmpty())

                    <p class="small text-muted mb-0">

                        Showing {{ $members->total() }} members

                    </p>

                @endif

            </div>

        </section>

    </div>

@endsection