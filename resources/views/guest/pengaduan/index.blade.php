@extends('layouts_guest.app')

@section('konten')

<style>
/* GRID WRAPPER */
.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 20px;
}

/* CARD STYLE BARU */
.card-modern {
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid #ececec;
    padding: 18px 20px;
    transition: .25s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}

.card-modern:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.08);
}

/* TICKET */
.ticket-tag {
    font-size: 12px;
    background: #f1f1f1;
    padding: 4px 8px;
    border-radius: 6px;
}

/* BADGE STATUS MODERN */
.status-badge {
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 8px;
    font-weight: 600;
}

.status-pending { background: #fff8d1; color: #a98b00; }
.status-proses  { background: #dce9ff; color: #0041a3; }
.status-selesai { background: #d1ffe0; color: #007c37; }

/* ACTION BUTTON */
.card-actions a {
    width: 100%;
}
</style>

<div class="container mt-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-2">Riwayat Pengaduan</h4>

        <a class="btn btn-primary" href="{{ route('guest.pengaduan.ajukan') }}">
            <i class="bi bi-plus-circle"></i> Ajukan Pengaduan
        </a>
    </div>

    {{-- FILTER PANEL --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <style>
            .filter-row {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                align-items: flex-end;
            }
            .filter-group {
                flex: 1;
                min-width: 260px;
            }

            /* Input Modern */
            .filter-group input,
            .filter-group select {
                border-radius: 10px;
                padding: 10px 14px;
                border: 1px solid #dcdcdc;
                transition: .2s ease;
            }

            .filter-group input:focus,
            .filter-group select:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 3px rgba(13,110,253,.15);
            }

            /* Label */
            .filter-group label {
                font-weight: 600;
                margin-bottom: 4px;
                display: inline-block;
            }
        </style>

        <div class="filter-row">

            {{-- SEARCH --}}
            <div class="filter-group">
                <label>Cari Judul / Nama</label>
                <input type="text" id="searchNama" class="form-control"
                    placeholder="Ketik judul pengaduan...">
            </div>

            {{-- STATUS --}}
            <div class="filter-group">
                <select id="filterStatus" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="proses">Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            </div>
          </div>

    {{-- CARD LIST --}}
    <div id="cardContainer" class="grid-container">
        @foreach($pengaduan as $p)
        <div class="card-modern pengaduan-item"
            data-status="{{ strtolower($p->status) }}"
            data-nama="{{ strtolower($p->judul) }}"
            data-date="{{ strtotime($p->created_at) }}">

            <h5 class="fw-bold mb-1">{{ $p->judul }}</h5>

            <div class="ticket-tag mb-2">#{{ $p->nomor_tiket }}</div>

            <p class="text-muted small mb-1">
                <i class="bi bi-calendar"></i>
                {{ $p->created_at->format('d M Y, H:i') }}
            </p>

            <p class="text-muted small mb-3">
                <i class="bi bi-geo-alt"></i>
                {{ $p->lokasi_text ?? '-' }}
            </p>

            {{-- STATUS --}}
            <span class="status-badge 
                @if($p->status == 'pending') status-pending
                @elseif($p->status == 'proses') status-proses
                @else status-selesai
                @endif
            ">
                {{ ucfirst($p->status) }}
            </span>

            {{-- BUTTON --}}
            <div class="card-actions mt-3 d-flex gap-2">
                <a href="{{ route('guest.pengaduan.show', $p->pengaduan_id) }}"
                    class="btn btn-sm btn-outline-success">
                    <i class="bi bi-eye"></i> Detail
                </a>

                <a href="{{ route('guest.pengaduan.edit', $p->pengaduan_id) }}"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
            </div>

        </div>
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-4 mb-5">
        <nav>
            <ul class="pagination" id="paginationContainer"></ul>
        </nav>
    </div>

</div>

@endsection


@push('scripts')
<script>
let allItems = [...document.querySelectorAll('.pengaduan-item')];
let filteredItems = [...allItems];
const cardContainer = document.getElementById('cardContainer');

let itemsPerPage = 6;
let currentPage = 1;

// ======================================
// RENDER PAGINATION
// ======================================
function renderPagination() {
    const pagination = document.getElementById('paginationContainer');
    const totalPages = Math.ceil(filteredItems.length / itemsPerPage);

    pagination.innerHTML = "";

    if (totalPages <= 1) return;

    // Prev
    pagination.innerHTML += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="goToPage(${currentPage - 1})">Prev</a>
        </li>
    `;

    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `
            <li class="page-item ${currentPage === i ? 'active' : ''}">
                <a class="page-link" href="#" onclick="goToPage(${i})">${i}</a>
            </li>
        `;
    }

    // Next
    pagination.innerHTML += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="goToPage(${currentPage + 1})">Next</a>
        </li>
    `;
}

// ======================================
// GO TO PAGE
// ======================================
function goToPage(page) {
    const totalPages = Math.ceil(filteredItems.length / itemsPerPage);
    if (page < 1 || page > totalPages) return;

    currentPage = page;
    renderCards();
    renderPagination();
}

// ======================================
// RENDER CARDS WITH PAGINATION
// ======================================
function renderCards() {
    cardContainer.innerHTML = "";

    let start = (currentPage - 1) * itemsPerPage;
    let end = start + itemsPerPage;

    filteredItems.slice(start, end).forEach(item => {
        cardContainer.appendChild(item);
    });
}

// ======================================
// FILTERING
// ======================================
function applyFilters() {
    const searchText = document.getElementById('searchNama').value.toLowerCase();
    const statusValue = document.getElementById('filterStatus').value;

    filteredItems = allItems.filter(item => {
        const matchNama = item.dataset.nama.includes(searchText);
        const matchStatus = statusValue === "" || item.dataset.status === statusValue;
        return matchNama && matchStatus;
    });

    currentPage = 1;
    renderCards();
    renderPagination();
}

// ======================================
// EVENT LISTENERS
// ======================================
document.getElementById('searchNama').addEventListener('keyup', applyFilters);
document.getElementById('filterStatus').addEventListener('change', applyFilters);

// RUN AWAL
applyFilters();
</script>
@endpush
