<?php
// admin/ulasan.php
include 'header.php';
include '../koneksi.php';

$action  = $_GET['action'] ?? 'list';
// Menggunakan filter_var untuk validasi ID
$id      = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$message = '';

// --- Logika CRUD ---

// 1. CREATE (Tambah Ulasan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_ulasan'])) {
    $nama   = trim($_POST['nama_pelanggan']);
    $status = trim($_POST['status']);
    $isi    = trim($_POST['isi_ulasan']);
    $tag1   = trim($_POST['tag_satu']);
    $tag2   = trim($_POST['tag_dua']);

    $stmt = $koneksi->prepare("INSERT INTO ulasan (nama_pelanggan, status, isi_ulasan, tag_satu, tag_dua) VALUES (?, ?, ?, ?, ?)");
    // Tipe data: sssss (Semua string)
    $stmt->bind_param("sssss", $nama, $status, $isi, $tag1, $tag2);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Ulasan dari <b>" . htmlspecialchars($nama) . "</b> berhasil ditambahkan!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
    // [PERBAIKAN MINOR: Redireksi setelah POST untuk mencegah resubmission (Post/Redirect/Get pattern)]
    header('Location: ulasan.php?message=' . urlencode($message));
    exit(); 
}

// 2. UPDATE (Edit Ulasan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_ulasan'])) {
    $id_update = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $nama      = trim($_POST['nama_pelanggan']);
    $status    = trim($_POST['status']);
    $isi       = trim($_POST['isi_ulasan']);
    $tag1      = trim($_POST['tag_satu']);
    $tag2      = trim($_POST['tag_dua']);

    if ($id_update) {
        $stmt = $koneksi->prepare("UPDATE ulasan SET nama_pelanggan=?, status=?, isi_ulasan=?, tag_satu=?, tag_dua=? WHERE id=?");
        // Tipe data: sssssi (string, string, string, string, string, integer)
        $stmt->bind_param("sssssi", $nama, $status, $isi, $tag1, $tag2, $id_update);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Ulasan dari <b>" . htmlspecialchars($nama) . "</b> berhasil diperbarui!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
    // [PERBAIKAN MINOR: Redireksi setelah POST untuk mencegah resubmission (Post/Redirect/Get pattern)]
    header('Location: ulasan.php?message=' . urlencode($message));
    exit();
}

// 3. DELETE (Hapus Ulasan)
if ($action == 'delete' && $id) {
    $stmt = $koneksi->prepare("DELETE FROM ulasan WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Ulasan berhasil dihapus.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal menghapus ulasan.</div>";
    }
    $stmt->close();
    // [PERBAIKAN MINOR: Redireksi setelah DELETE untuk membersihkan URL]
    header('Location: ulasan.php?message=' . urlencode($message));
    exit();
}

// 4. READ (Ambil Data untuk List atau Edit)

// [PERBAIKAN: Tangkap pesan dari URL setelah redirect POST/DELETE]
if (isset($_GET['message'])) {
    $message = urldecode($_GET['message']);
}

if ($action == 'list') {
    // Diurutkan berdasarkan ID ASC
    $result = $koneksi->query("SELECT * FROM ulasan ORDER BY id ASC");
    $ulasan = $result->fetch_all(MYSQLI_ASSOC);
} elseif ($action == 'edit' && $id) {
    // Menggunakan Prepared Statement untuk READ data edit
    $stmt_select = $koneksi->prepare("SELECT * FROM ulasan WHERE id=?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result      = $stmt_select->get_result();
    $ulasan_data = $result->fetch_assoc();
    $stmt_select->close();

    if (! $ulasan_data) {
        // Jika data tidak ditemukan, set pesan dan redirect
        $message = "<div class='alert alert-warning'>Data ulasan tidak ditemukan.</div>";
        header('Location: ulasan.php?message=' . urlencode($message));
        exit();
    }
}
?>

<h1 class="h2">Kelola Ulasan Pelanggan</h1>
<hr>

<?php echo $message ?>

<?php if ($action == 'list'): ?>
<a href="?action=add" class="btn btn-primary mb-3">Tambah Ulasan Baru</a>
<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th> <th>Nama</th>
                <th>Status</th>
                <th>Isi Ulasan</th>
                <th>Tag</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?> 
            <?php foreach ($ulasan as $review): ?>
            <tr>
                <td><?php echo $no++; ?></td> 
                <td><?php echo htmlspecialchars($review['nama_pelanggan']) ?></td>
                <td><?php echo htmlspecialchars($review['status']) ?></td>
                <td><?php echo substr(htmlspecialchars($review['isi_ulasan']), 0, 50) . (strlen($review['isi_ulasan']) > 50 ? '...' : '') ?></td>
                <td>
                    <span class="badge bg-info text-dark"><?php echo htmlspecialchars($review['tag_satu']) ?></span>
                    <?php if (!empty($review['tag_dua'])): ?>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars($review['tag_dua']) ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="?action=edit&id=<?php echo htmlspecialchars($review['id']) ?>" class="btn btn-sm btn-info">Edit</a>
                    <a href="?action=delete&id=<?php echo htmlspecialchars($review['id']) ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Yakin ingin menghapus ulasan ini?');">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php elseif ($action == 'add' || $action == 'edit'): ?>
<h3 class="mt-4"><?php echo $action == 'add' ? 'Tambah' : 'Edit' ?> Ulasan</h3>
<form method="POST" action="?action=<?php echo $action ?>">
    <?php if ($action == 'edit'): ?>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($ulasan_data['id'] ?? '') ?>">
    <?php endif; ?>

    <div class="form-group mb-3"> 
        <label for="nama_pelanggan">Nama Pelanggan</label>
        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan"
            value="<?php echo htmlspecialchars($ulasan_data['nama_pelanggan'] ?? '') ?>" required>
    </div>
    <div class="form-group mb-3">
        <label for="status">Status</label>
        <input type="text" class="form-control" id="status" name="status"
            value="<?php echo htmlspecialchars($ulasan_data['status'] ?? 'Pelanggan') ?>" required> </div>
    <div class="form-group mb-3">
        <label for="isi_ulasan">Isi Ulasan</label>
        <textarea class="form-control" id="isi_ulasan" name="isi_ulasan" rows="4"
            required><?php echo htmlspecialchars($ulasan_data['isi_ulasan'] ?? '') ?></textarea>
    </div>
    <div class="row">
        <div class="col-md-6 form-group mb-3">
            <label for="tag_satu">Tag 1 (Wajib)</label>
            <input type="text" class="form-control" id="tag_satu" name="tag_satu"
                value="<?php echo htmlspecialchars($ulasan_data['tag_satu'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 form-group mb-3">
            <label for="tag_dua">Tag 2 (Opsional)</label>
            <input type="text" class="form-control" id="tag_dua" name="tag_dua"
                value="<?php echo htmlspecialchars($ulasan_data['tag_dua'] ?? '') ?>">
        </div>
    </div>

    <button type="submit" name="<?php echo $action == 'add' ? 'tambah_ulasan' : 'edit_ulasan' ?>"
        class="btn btn-success me-2">Simpan</button> <a href="ulasan.php" class="btn btn-secondary">Batal</a>
</form>
<?php endif; ?>

<?php include 'footer.php'; ?>