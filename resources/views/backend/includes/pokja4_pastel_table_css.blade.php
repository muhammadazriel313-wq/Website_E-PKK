{{-- Gaya tabel Pokja IV pastel biru (samakan warna, border, dan font dengan model tabel Kesehatan) --}}
@once
<style>
  .table-responsive {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    border-radius: 14px !important;
    border: 1px solid #c5dff0 !important;
    background: #fff !important;
    box-shadow: 0 6px 20px rgba(1, 106, 163, .08) !important;
  }
  .table-responsive::-webkit-scrollbar { height: 8px; }
  .table-responsive::-webkit-scrollbar-track { background: #eef6fb !important; border-radius: 10px; }
  .table-responsive::-webkit-scrollbar-thumb { background: #a9d6ee !important; border-radius: 10px; }
  .table-responsive::-webkit-scrollbar-thumb:hover { background: #7fbde0 !important; }

  .table-responsive table,
  .table-responsive table.table,
  .table-responsive table.table-pokja4 {
    border-collapse: collapse !important;
    width: 100%;
    margin: 0 !important;
    font-family: "Poppins", sans-serif !important;
    font-size: 13px !important;
    color: #35566b !important;
  }

  .table-responsive table th,
  .table-responsive table td,
  .table-responsive table.table-bordered th,
  .table-responsive table.table-bordered td {
    border: 1px solid #c5dff0 !important;
  }

  /* Header baris utama */
  .table-responsive thead th {
    position: static !important;
    writing-mode: horizontal-tb !important;
    text-orientation: mixed !important;
    transform: none !important;
    white-space: normal !important;
    text-transform: none !important;
    letter-spacing: .2px !important;
    text-align: center !important;
    vertical-align: middle !important;
    padding: 10px 12px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    color: #0b4a6b !important;
    background: #d4e9f7 !important;
  }

  .table-responsive thead tr:first-child th[colspan] {
    background: #c4e4f5 !important;
    color: #08425f !important;
  }

  .table-responsive thead tr:nth-child(2) th {
    background: #e1f1fa !important;
    color: #0b4a6b !important;
  }

  .table-responsive thead th.group-header {
    background: #a9d6ee !important;
    color: #08425f !important;
  }

  /* Body */
  .table-responsive tbody td,
  .table-responsive tbody th {
    padding: 10px 12px !important;
    font-size: 13px !important;
    vertical-align: middle !important;
    background-color: #fff !important;
    color: #35566b !important;
  }

  .table-responsive tbody tr:nth-child(even) td,
  .table-responsive tbody tr:nth-child(even) th {
    background-color: #f6fbfe !important;
  }

  .table-responsive tbody tr:hover td,
  .table-responsive tbody tr:hover th {
    background-color: #e8f4fb !important;
  }
</style>
@endonce
