@extends('layouts.admin')
@section('title', 'Registered Users')

@section('content')
<div class="card-dark p-4">
    <h5 style="font-weight:700;color:#fff;margin-bottom:1.5rem">User Management</h5>

    <div class="table-responsive">
        <table class="table table-dark-custom">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Total Bookings</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:.9rem">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div style="font-weight:600;color:#fff">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1" style="font-size:.75rem">
                            {{ $user->bookings_count }} Bookings
                        </span>
                    </td>
                    <td style="font-size:.85rem;color:var(--muted)">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user account? All their bookings will also be deleted.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-custom" style="border:none">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
