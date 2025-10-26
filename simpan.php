<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "pendaftaran_mhs", 3308);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek tipe form
$form_type = isset($_POST['form_type']) ? $_POST['form_type'] : '';

if ($form_type == 'data_diri') {
    // Ambil data dari form data-diri
    $nama = $_POST['name'];
    $tempat_lahir = $_POST['place'];
    $tanggal_lahir = $_POST['birthdate'];
    $jenis_kelamin = $_POST['jk'];
    $agama = $_POST['agama'];
    $kewarganegaraan = $_POST['cityzen'];
    $alamat = $_POST['addres'];
    $kota = $_POST['city'];
    $provinsi = $_POST['provinsi'];
    $nik = $_POST['nik'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];

    $query = "INSERT INTO data_diri 
              (nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, kewarganegaraan, alamat, kota, provinsi, nik, telp, email)
              VALUES 
              ('$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', '$kewarganegaraan', '$alamat', '$kota', '$provinsi', '$nik', '$telp', '$email')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            
        window.parent.nextStep(); // 🔹 lanjut step berikut di index.html
      </script>";

    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

} elseif ($form_type == 'data_keluarga') {
    $nama_ayah = $_POST['nama_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
    $nama_wali = isset($_POST['nama_wali']) ? $_POST['nama_wali'] : '';
    $pekerjaan_ortu = $_POST['pekerjaan_ortu'];
    $penghasilan_orang_tua = $_POST['penghasilan_orang_tua'];
    $alamat_ortu = $_POST['alamat_ortu'];
    $telp_ortu = $_POST['telp_ortu'];

    $query = "INSERT INTO data_keluarga 
              (nama_ayah, nama_ibu, nama_wali, pekerjaan, penghasilan, alamat, telp)
              VALUES 
              ('$nama_ayah', '$nama_ibu', '$nama_wali', '$pekerjaan_ortu', '$penghasilan_orang_tua', '$alamat_ortu', '$telp_ortu')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                
                window.parent.nextStep(); // 🔹 lanjut step berikut di index.html

              </script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

} elseif ($form_type == 'pendidikan') {
    $nama_sekolah = $_POST['sekolah'];
    $jurusan_sekolah = $_POST['jurusan_sekolah'];
    $tahun_lulus = $_POST['tahun_lulus'];
    $nomor_ijazah = $_POST['ijazah'];
    $nisn = $_POST['nisn'];
    $nilai_rata = $_POST['nilai_rata'];
    $alamat_sekolah = $_POST['alamat_sekolah'];

    $query = "INSERT INTO data_pendidikan
              (nama_sekolah, jurusan_sekolah, tahun_lulus, nomor_ijazah, nisn, nilai_rata, alamat_sekolah)
              VALUES
              ('$nama_sekolah', '$jurusan_sekolah', '$tahun_lulus', '$nomor_ijazah', '$nisn', '$nilai_rata', '$alamat_sekolah')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                
                window.parent.nextStep(); // 🔹 lanjut step berikut di index.html

              </script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

} elseif ($form_type == 'pilihan') {
    $prodi1 = $_POST['prodi1'];
    $prodi2 = isset($_POST['prodi2']) ? $_POST['prodi2'] : '';
    $jalur = $_POST['jalur'];
    $jenis_kelas = isset($_POST['jenis_kelas']) ? $_POST['jenis_kelas'] : '';
    $status_daftar = isset($_POST['status_daftar']) ? $_POST['status_daftar'] : '';
    $beasiswa = isset($_POST['beasiswa']) ? $_POST['beasiswa'] : '';

    $query = "INSERT INTO data_pilihan
              (prodi1, prodi2, jalur, jenis_kelas, status_daftar, beasiswa)
              VALUES
              ('$prodi1', '$prodi2', '$jalur', '$jenis_kelas', '$status_daftar', '$beasiswa')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                
                window.parent.nextStep(); // 🔹 lanjut step berikut di index.html

              </script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

} elseif ($form_type == 'dokumen') {
    // Folder upload
    $upload_dir = "uploads/";

    function uploadFile($file_input_name) {
        global $upload_dir;
        if(isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            $filename = time() . "_" . basename($_FILES[$file_input_name]['name']);
            $target_file = $upload_dir . $filename;
            if(move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $target_file)) {
                return $target_file;
            }
        }
        return null;
    }

    // Upload semua file
    $foto = uploadFile('foto');
    $ktp = uploadFile('ktp');
    $kk = uploadFile('kk');
    $rapor = uploadFile('rapor');
    $ijazah = uploadFile('ijazah');
    $sertifikat = uploadFile('sertifikat');
    $portofolio = uploadFile('portofolio');

    $query = "INSERT INTO dokumen
        (foto, ktp, kk, rapor, ijazah, sertifikat, portofolio)
        VALUES
        ('$foto', '$ktp', '$kk', '$rapor', '$ijazah', '$sertifikat', '$portofolio')";

    if(mysqli_query($koneksi, $query)){
        echo "<script>
                
                window.parent.nextStep(); // 🔹 lanjut step berikut di index.html

              </script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
    } elseif ($form_type == 'pernyataan') {
    // Ambil data dari form pernyataan
    $setuju = isset($_POST['setuju']) ? 1 : 0;

    // Simpan ke tabel (opsional, kalau kamu mau catat bahwa user sudah setuju)
    $query = "INSERT INTO data_pernyataan (setuju) VALUES ('$setuju')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Pernyataan berhasil disimpan! Terima kasih telah melakukan pendaftaran.');
                window.location.href='akhir.html';
              </script>";
    } else {
        echo 'Error: ' . $query . '<br>' . mysqli_error($koneksi);
    }


} else {
    echo "Form tidak dikenali!";
}

mysqli_close($koneksi);
?>
