@extends('layouts.main')

@section('contents')
    <div class="page-inner">
        <x-page-header title="Data Tagihan" :breadcrumbs="[['label' => 'Tagihan']]" />

        <button type="button" class="btn btn-sm my-2 btn-primary" data-bs-toggle="modal" data-bs-target="#modalForm">
            <i class="fas fa-print me-1"></i> Export
        </button>
        <x-table-card title="Data Tagihan" addUrl="{{ route('tagihan.create') }}" modal="true">
            <table id="basic-datatables" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($biils as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-nowrap">{{ $item->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->month)->translatedFormat('F') }}</td>
                            <td>{{ $item->year }}</td>
                            <td>{{ $item->amount }}</td>
                            <td>
                                @if ($item->status == 'lunas')
                                    <span class="badge badge-success badge-sm">{{ ucfirst($item->status) }}</span>
                                @else
                                    <span class="badge badge-danger badge-sm">{{ ucfirst($item->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <x-action-button delete-url="{{ route('tagihan.destroy', $item->id) }}">
                                    <button type="button" class="btn btn-icon btn-warning" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </x-action-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- MODAL EDIT --}}
            @foreach ($biils as $item)
                <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                    aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('tagihan.update', $item->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Tagihan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="user_id_{{ $item->id }}" class="form-label">User</label>
                                    <select name="user_id" id="user_id_{{ $item->id }}" class="form-control" required>
                                        <option value="" disabled>-- Pilih User --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $item->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <x-form.text-input type="number" label="Total Tagihan"
                                    placeholder="100000 (tanpa titik/koma)" name="amount" value="{{ $item->amount }}"
                                    required />
                                <x-form.text-input type="month" label="Bulan" name="month" value="{{ $item->month }}"
                                    required />
                                <x-form.text-input type="number" label="Tahun" name="year" value="{{ $item->year }}"
                                    required />
                                <div class="mb-3">
                                    <label for="status_{{ $item->id }}" class="form-label">Status</label>
                                    <select name="status" id="status_{{ $item->id }}" class="form-control" required>
                                        <option value="belum bayar" {{ $item->status == 'belum bayar' ? 'selected' : '' }}>
                                            Belum Bayar</option>
                                        <option value="sudah bayar" {{ $item->status == 'sudah bayar' ? 'selected' : '' }}>
                                            Sudah Bayar</option>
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
                <form action="{{ route('tagihan.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormLabel">Tambah Tagihan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user" class="form-label">User</label>
                            <select name="user_id" id="user" class="form-control" required>
                                <option value="" selected disabled>-- Pilih User --</option>
                                @foreach ($users as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-form.text-input type="number" label="Total Tagihan" placeholder="100000 (tanpa titik/koma)"
                            name="amount" required />
                        <x-form.text-input type="month" label="Bulan" name="month" required />
                        <x-form.text-input type="number" placeholder="2024" label="Tahun" name="year" required />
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
