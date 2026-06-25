@extends('layouts.main')

@section('contents')
    <div class="page-inner">
        <x-page-header title="Data Pelanggan" :breadcrumbs="[['label' => 'Pelanggan']]" />

        <x-table-card title="Data Pelanggan" addUrl="{{ route('pelanggan.create') }}" modal="true">
            <table id="basic-datatables" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                <span class="badge badge-{{ $item->role == 'admin' ? 'primary' : 'secondary' }}">
                                    {{ ucfirst($item->role) }}
                                </span>
                            </td>
                            <td>
                                <x-action-button delete-url="{{ route('pelanggan.destroy', $item->id) }}">
                                    <button type="button" class="btn btn-icon btn-warning" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </x-action-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data yang tersedia.</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            {{-- MODAL EDIT --}}
            @foreach ($users as $item)
                <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                    aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('pelanggan.update', $item->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Pengguna</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <x-form.text-input label="Nama" name="name" value="{{ $item->name }}" required />
                                <x-form.text-input type="email" label="Email" name="email" value="{{ $item->email }}"
                                    required />
                                <x-form.text-input type="password" label="Password (Opsional)" name="password"
                                    placeholder="Kosongkan jika tidak diubah" />
                                <div class="mb-3">
                                    <label for="role_{{ $item->id }}" class="form-label">Role</label>
                                    <select name="role" id="role_{{ $item->id }}" class="form-control" required>
                                        <option value="admin" {{ $item->role == 'admin' ? 'selected' : '' }}>Admin
                                        </option>
                                        <option value="user" {{ $item->role == 'user' ? 'selected' : '' }}>User</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach


        </x-table-card>

        {{-- MODAL CREATE --}}
        <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('pelanggan.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormLabel">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <x-form.text-input label="Nama" name="name" required />
                        <x-form.text-input type="email" label="Email" name="email" required />
                        <x-form.text-input type="password" label="Password" name="password" required />
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Kamu Yakin?',
                text: "Kamu Tidak Bisa Mengembalikan Data!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.submit();
                }
            });
        }

        $(document).ready(function() {
            $("#basic-datatables").DataTable({});
        });
    </script>
@endpush
