<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">
                <div class="delete-icon mb-3"><i class="bi bi-trash3"></i></div>
                <h5 class="fw-bold">Hapus data karyawan?</h5>
                <p class="text-muted mb-0">
                    Data atas nama <strong id="deleteName"></strong> akan dihapus permanen
                    dan tidak dapat dikembalikan.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center pt-0 pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Ya, hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Isi alamat hapus & nama karyawan sesuai tombol yang diklik
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteForm').action = button.dataset.action;
        document.getElementById('deleteName').textContent = button.dataset.nama;
    });
</script>
@endpush