@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #6B1D1D;">{{ __('messages.users') }}</h3>
                <p class="text-muted small mb-0">{{ __('messages.manage_users_desc') }}</p>
            </div>
            <button type="button" class="btn btn-marun rounded-pill px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#createUserModal">
                + {{ __('messages.add_user') }}
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">{{ __('messages.full_name') }}</th>
                            <th>Email</th>
                            <th>WhatsApp</th>
                            <th>Role</th>
                            <th class="text-end pe-4">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td><span class="badge rounded-pill bg-secondary text-uppercase">{{ $user->role }}</span></td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-marun rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editUser{{ $user->id }}">
                                            {{ __('messages.edit') }}
                                        </button>
                                        @if (auth()->id() != $user->id)
                                            <form action="{{ route('user.delete', $user->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    {{ __('messages.delete') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($users as $user)
        <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow bg-white">
                    <form action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" style="color: #6B1D1D;">{{ __('messages.edit_user') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('messages.full_name') }}</label>
                                <input type="text" name="user_name" class="form-control rounded-3" value="{{ $user->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="user_email" class="form-control rounded-3" value="{{ $user->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">WhatsApp</label>
                                <input type="text" name="user_phone" class="form-control rounded-3" value="{{ $user->phone }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Role</label>
                                <select name="user_role" class="form-select rounded-3" required>
                                    <option value="pembeli" {{ $user->role == 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                                    <option value="penjual" {{ $user->role == 'penjual' ? 'selected' : '' }}>Penjual</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">
                                {{ __('messages.cancel') }}
                            </button>
                            <button type="submit" class="btn btn-marun rounded-pill px-4 fw-semibold">
                                {{ __('messages.update') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow bg-white">
                <form action="{{ route('user.process') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" style="color: #6B1D1D;">{{ __('messages.add_user') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.full_name') }}</label>
                            <input type="text" name="user_name" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="user_email" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">WhatsApp</label>
                            <input type="text" name="user_phone" class="form-control rounded-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="user_role" class="form-select rounded-3" required>
                                <option value="pembeli">Pembeli</option>
                                <option value="penjual">Penjual</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">{{ __('messages.password') }}</label>
                            <input type="password" name="user_password" class="form-control rounded-3" minlength="6" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">
                            {{ __('messages.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-marun rounded-pill px-4 fw-semibold">
                            {{ __('messages.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection