@extends('layouts.main')

@section('contents')
    <div class="page-inner">
        <x-page-header title="Data Pembayaran" :breadcrumbs="[['label' => 'Pembayaran']]" />

        <x-table-card title="Data Pembayaran" addUrl="{{ route('history-pembayaran.create') }}" modal="true">
            <table id="basic-datatables" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayarans as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-nowrap">{{ $item->user->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->payment_date)->translatedFormat('d F Y') }}</td>
                            <td>
                                @php
                                    $badge = match ($item->method) {
                                        'manual' => 'primary',
                                        'transfer' => 'info',
                                        'qris' => 'success',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge badge-{{ $badge }} badge-sm">{{ ucfirst($item->method) }}</span>
                            </td>
                            <td>Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                            <td class="text-end text-capitalize">
                                @if ($item->status == 'success')
                                    <span class="badge badge-success">{{ $item->status }}</span>
                                @elseif ($item->status == 'pending')
                                    <span class="badge badge-warning">{{ $item->status }}</span>
                                @else
                                    <span class="badge badge-danger">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                <x-action-button delete-url="{{ route('history-pembayaran.destroy', $item->id) }}">
                                    <button type="button" class="btn btn-icon btn-warning" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    {{-- konfirmasi --}}
                                    <!-- Tombol buka modal ubah status -->
                                    <button type="button" class="btn btn-icon btn-info" title="Ubah Status"
                                        data-bs-toggle="modal" data-bs-target="#statusModal{{ $item->id }}">
                                        <i class="fas fa-check"></i>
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
            @foreach ($pembayarans as $item)
                <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                    aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('history-pembayaran.update', $item->id) }}" method="POST"
                            class="modal-content">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="bill_id_{{ $item->id }}" class="form-label">User</label>
                                    <select name="tagihan_id" id="bill_id_{{ $item->id }}" class="form-control"
                                        required>
                                        <option value="" disabled>-- Pilih User --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $item->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <x-form.text-input type="number" label="Total Pembayaran" name="amount"
                                    value="{{ $item->amount }}" required />
                                <x-form.text-input type="date" label="Tanggal Pembayaran" name="payment_date"
                                    value="{{ $item->payment_date }}" required />
                                <div class="mb-3">
                                    <label for="method_{{ $item->id }}" class="form-label">Metode Pembayaran</label>
                                    <select name="method" id="method_{{ $item->id }}" class="form-control" required>
                                        <option value="manual" {{ $item->method == 'manual' ? 'selected' : '' }}>Manual
                                        </option>
                                        <option value="transfer" {{ $item->method == 'transfer' ? 'selected' : '' }}>
                                            Transfer</option>
                                        <option value="qris" {{ $item->method == 'qris' ? 'selected' : '' }}>Qris
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="keterangan_{{ $item->id }}" class="form-label">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" id="keterangan_{{ $item->id }}" rows="4">{{ $item->keterangan }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>

                
        <!-- Modal Ubah Status -->
        <div class="modal fade" id="statusModal{{ $item->id }}" tabindex="-1"
            aria-labelledby="statusModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('history-pembayaran.updateStatus', $item->id) }}" method="POST"
                    class="modal-content">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel{{ $item->id }}">Ubah Status Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah kamu yakin ingin mengubah status pembayaran <strong>{{ $item->user->name }}</strong>?</p>
                        <div class="form-group mt-3">
                            <label for="status_ubah{{ $item->id }}">Pilih Status</label>
                            <select name="status" id="status_ubah{{ $item->id }}" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Status --</option>
                                <option value="success">Success</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ubah Status</button>
                    </div>
                </form>
            </div>
        </div>
            @endforeach

        </x-table-card>

        {{-- MODAL CREATE --}}
        <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('history-pembayaran.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormLabel">Tambah Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">User</label>
                            <select name="user_id" id="user_id" class="form-control" required>
                                <option value="" selected disabled>-- Pilih User --</option>
                                @foreach ($users as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-form.text-input type="number" label="Total Pembayaran" name="amount" required />
                        <x-form.text-input type="date" label="Tanggal Pembayaran" name="payment_date" required />
                        <div class="mb-3">
                            <label for="method" class="form-label">Metode Pembayaran</label>
                            <select name="method" id="method" class="form-control" required>
                                <option value="" selected disabled>-- Pilih Metode --</option>
                                <option value="manual">Manual</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">Qris</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" id="keterangan" rows="4"></textarea>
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
                text: "Kamu tidak bisa mengembalikan data!",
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
