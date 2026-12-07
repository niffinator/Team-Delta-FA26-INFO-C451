<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Services\MemberService;
use App\Services\MemberSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the member search term
        $searchInput = $request->query('search', '');

        $search = is_string($searchInput)
            ? trim($searchInput)
            : '';

        // Build the member search query
        $members = Member::query()

            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($query) use ($search) {

                    // Search general member information
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");

                    // Allow exact Member ID searches
                    if (ctype_digit($search)) {

                        $query->orWhere('member_id', $search);

                    }

                });

            })

            // Maintain a consistent result order
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->orderBy('member_id')

            // Retrieve 10 records per page
            ->paginate(10)

            // Preserve search information when changing pages
            ->withQueryString();

        // Send the search results to the Members view
        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        // Restrict member creation to librarians
        Gate::authorize('manage-members');

        return view('members.create');
    }

    public function store(Request $request, MemberService $memberService)
    {
        // Verify that the user is authorized to create members
        Gate::authorize('manage-members');

        // Validate member information before creating the record
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('members', 'email'),
            ],
            'phone' => ['required', 'string', 'max:255'],
        ]);

        // Pass validated information to the member service
        $memberService->createMember($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member added successfully.');
    }

    public function destroy(Member $member)
    {
        if (
            $member->transactions()->exists()
            || $member->holds()->exists()
        ) {
            return redirect()
                ->route('members.index')
                ->with(
                    'error',
                    'This member cannot be removed because they have transaction or hold records.'
                );
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member removed successfully.');
    }
}
