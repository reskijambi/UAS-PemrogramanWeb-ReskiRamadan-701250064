
<?php
session_start();

// CLASS MAHASISWA (OOP)
class Mahasiswa {
    private $nama;
    private $nim;
    private $tugas;
    private $uts;
    private $uas;

    public function __construct($nama, $nim, $tugas, $uts, $uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->tugas = $tugas;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    // Menghitung nilai akhir
    public function hitungNilai() {
        return ($this->tugas * 0.3) +
               ($this->uts * 0.3) +
               ($this->uas * 0.4);
    }

    // Menentukan grade menggunakan switch
    public function getGrade() {
        $nilai = $this->hitungNilai();

        switch (true) {
            case ($nilai >= 85):
                return "A";
            case ($nilai >= 75):
                return "B";
            case ($nilai >= 65):
                return "C";
            case ($nilai >= 50):
                return "D";
            default:
                return "E";
        }
    }

    // Menentukan status kelulusan
    public function getStatus() {
        return $this->hitungNilai() >= 65
            ? "Lulus"
            : "Tidak Lulus";
    }

    // Mengambil seluruh data
    public function getData() {
        return [
            "nama" => $this->nama,
            "nim" => $this->nim,
            "tugas" => $this->tugas,
            "uts" => $this->uts,
            "uas" => $this->uas,
            "nilai" => $this->hitungNilai(),
            "grade" => $this->getGrade(),
            "status" => $this->getStatus()
        ];
    }
}

// Menyiapkan session
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}

$error = "";

// Proses input data
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    // Validasi nama
    if ($nama == "") {
        $error = "Nama mahasiswa wajib diisi.";
    }
    // Validasi NIM
    elseif ($nim == "" || !ctype_digit($nim)) {
        $error = "NIM harus berupa angka.";
    }
    // Validasi nilai harus angka
    elseif (
        !is_numeric($tugas) ||
        !is_numeric($uts) ||
        !is_numeric($uas)
    ) {
        $error = "Semua nilai harus berupa angka.";
    }
    // Validasi nilai 0 sampai 100
    elseif (
        $tugas < 0 || $tugas > 100 ||
        $uts < 0 || $uts > 100 ||
        $uas < 0 || $uas > 100
    ) {
        $error = "Nilai harus berada antara 0 sampai 100.";
    }
    else {
        $data = new Mahasiswa(
            $nama,
            $nim,
            $tugas,
            $uts,
            $uas
        );

        $_SESSION['mahasiswa'][] = $data;

        header("Location: index.php");
        exit;
    }
}

// FITUR BARU: Menghapus satu mahasiswa
if (isset($_POST['hapus'])) {
    $index = (int) $_POST['index'];

    if (isset($_SESSION['mahasiswa'][$index])) {
        unset($_SESSION['mahasiswa'][$index]);

        // Merapikan index array
        $_SESSION['mahasiswa'] = array_values(
            $_SESSION['mahasiswa']
        );
    }

    header("Location: index.php");
    exit;
}

// Menghapus seluruh data
if (isset($_POST['reset'])) {
    $_SESSION['mahasiswa'] = [];

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Nilai Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container py-5">

    <div class="text-center mb-4">
        <h2>Sistem Pengelolaan Nilai Mahasiswa</h2>
        <p class="text-secondary">
            Aplikasi Pengolahan Nilai Mahasiswa
        </p>
    </div>

    <!-- FORM INPUT -->
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            Input Data Mahasiswa
        </div>

        <div class="card-body">

            <?php if ($error != ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama mahasiswa"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIM</label>

                    <input type="text"
                           name="nim"
                           class="form-control"
                           placeholder="Masukkan NIM"
                           required>
                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nilai Tugas</label>

                        <input type="number"
                               name="tugas"
                               class="form-control"
                               min="0"
                               max="100"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nilai UTS</label>

                        <input type="number"
                               name="uts"
                               class="form-control"
                               min="0"
                               max="100"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nilai UAS</label>

                        <input type="number"
                               name="uas"
                               class="form-control"
                               min="0"
                               max="100"
                               required>
                    </div>

                </div>

                <button type="submit"
                        name="simpan"
                        class="btn btn-primary">
                    Simpan Data
                </button>

            </form>

        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            Data Nilai Mahasiswa
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped text-center">

                    <thead class="table-primary">

                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (count($_SESSION['mahasiswa']) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($_SESSION['mahasiswa'] as $index => $mhs): ?>

                                <?php $data = $mhs->getData(); ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['nama']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['nim']) ?>
                                    </td>

                                    <td><?= $data['tugas'] ?></td>

                                    <td><?= $data['uts'] ?></td>

                                    <td><?= $data['uas'] ?></td>

                                    <td>
                                        <?= number_format($data['nilai'], 2) ?>
                                    </td>

                                    <td>
                                        <strong><?= $data['grade'] ?></strong>
                                    </td>

                                    <td>
                                        <?php if ($data['status'] == "Lulus"): ?>

                                            <span class="badge bg-success">
                                                Lulus
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-danger">
                                                Tidak Lulus
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <!-- FITUR HAPUS SATU DATA -->
                                    <td>

                                        <form method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                            <input type="hidden"
                                                   name="index"
                                                   value="<?= $index ?>">

                                            <button type="submit"
                                                    name="hapus"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="10">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- TOTAL MAHASISWA DAN RESET -->
            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    Total Mahasiswa:
                    <?= count($_SESSION['mahasiswa']) ?>
                </strong>

                <form method="POST"
                      onsubmit="return confirm('Hapus semua data mahasiswa?')">

                    <button type="submit"
                            name="reset"
                            class="btn btn-danger btn-sm">
                        Reset Semua Data
                    </button>

                </form>

            </div>

        </div>
    </div>

    <p class="text-center text-secondary mt-4">
        UAS Pemrograman Web 2
    </p>

</div>

</body>
</html>
