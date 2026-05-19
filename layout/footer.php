</div> <!-- end content -->
</main>
</body>
</html>


<?php if(isset($_GET['pesan']) || isset($_GET['success'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pesan = "<?= isset($_GET['pesan']) ? $_GET['pesan'] : (isset($_GET['success']) ? $_GET['success'] : '') ?>";

    let title = '';
    let text = '';
    let icon = 'success';

    switch(pesan) {
        case 'login':
            title = 'Berhasil!';
            text = 'Login berhasil.';
            break;

        case 'logout':
            title = 'Berhasil!';
            text = 'Logout berhasil.';
            break;

        case 'tambah':
            title = 'Berhasil!';
            text = 'Data berhasil ditambahkan.';
            break;

        case 'edit':
            title = 'Berhasil!';
            text = 'Data berhasil diperbarui.';
            break;

        case 'hapus':
            title = 'Berhasil!';
            text = 'Data berhasil dihapus.';
            break;
    }

    if (text !== '') {
        Swal.fire({
            icon: icon,
            title: title,
            text: text,
            timer: 2000,
            showConfirmButton: false
        });
    }
});
</script>
<?php endif; ?>