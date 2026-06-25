@props(['modal' => false])

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">{{ $title }}</h4>
                @if ($addAction ?? false)
                    {{ $addAction }}
                @elseif ($addUrl ?? false)
                    @if ($modal ?? false)
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modalForm">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    @else
                        <a href="{{ $addUrl }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </a>
                    @endif
                @endif

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
