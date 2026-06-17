<?php

class User
{
    private $nama;
    private $alamat;

    public function __construct($nama, $alamat)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getAlamat()
    {
        return $this->alamat;
    }
}

class Pembeli extends User
{
    public function lacakPaket()
    {
        return "Paket sedang dilacak";
    }
}

class Kurir extends User
{
    public function antarPaket()
    {
        return "Kurir sedang mengantar paket";
    }
}

class Paket
{
    private $resi;
    private $berat;
    private $status;

    public function __construct($resi, $berat)
    {
        $this->resi = $resi;
        $this->berat = $berat;
        $this->status = "Diproses";
    }

    public function getResi()
    {
        return $this->resi;
    }

    public function getBerat()
    {
        return $this->berat;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function updateStatus($status)
    {
        $this->status = $status;
    }

    public function cekResi()
    {
        return preg_match('/^[0-9]{5}$/', $this->resi)
            ? "Valid"
            : "Tidak Valid";
    }
}

class Gudang
{
    private $lokasi;

    public function __construct($lokasi)
    {
        $this->lokasi = $lokasi;
    }

    public function getLokasi()
    {
        return $this->lokasi;
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>QuickShip - Sistem Pengiriman Paket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .container {
            width: 40%;
            margin: 20px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        button {
            background: blue;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            opacity: .9;
        }

        table {
            width: 100%;
        }

        td,
        th {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card">
            <h2>Sistem Pengiriman Paket</h2>

            <form method="POST">
                Nama:
                <input type="text" name="nama" required>

                Alamat:
                <input type="text" name="alamat" required>

                Nomor Resi:
                <input type="text" name="resi" maxlength="5" required>

                Berat Paket (Kg):
                <input type="number" name="berat" required>

                <button type="submit" name="cek">Cek Pengiriman</button>
            </form>
        </div>

        <?php
        if (isset($_POST['cek'])) {

            $resi = trim($_POST['resi']);


            $pembeli = new Pembeli($_POST['nama'], $_POST['alamat']);

            $daftarKurir = [
                ["Ahmad", "Bekasi"],
                ["Budi", "Jakarta"],
                ["Rizky", "Tangerang"],
                ["Dani", "Depok"]
            ];

            $randomKurir = $daftarKurir[array_rand($daftarKurir)];

            $kurir = new Kurir($randomKurir[0], $randomKurir[1]);

            $paket = new Paket($resi, $_POST['berat']);
            $gudang = new Gudang("Bekasi");

            $paket->updateStatus("Sedang Diantar");
        ?>

            <div class="card">
                <h2>Riwayat Pengiriman</h2>

                <table>
                    <tr>
                        <th>Nama Pembeli</th>
                        <td><?= $pembeli->getNama(); ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td><?= $pembeli->getAlamat(); ?></td>
                    </tr>
                    <tr>
                        <th>Nomor Resi</th>
                        <td><?= $paket->getResi(); ?></td>
                    </tr>
                    <tr>
                        <th>Berat Paket</th>
                        <td><?= $paket->getBerat(); ?> Kg</td>
                    </tr>
                    <tr>
                        <th>Validasi Resi</th>
                        <td><?= $paket->cekResi(); ?></td>
                    </tr>
                    <tr>
                        <th>Kurir</th>
                        <td><?= $kurir->getNama(); ?></td>
                    </tr>
                    <tr>
                        <th>Asal Kurir</th>
                        <td><?= $kurir->getAlamat(); ?></td>
                    </tr>
                    <tr>
                        <th>Gudang</th>
                        <td><?= $gudang->getLokasi(); ?></td>
                    </tr>
                </table>
            </div>

            <div class="card">
                <h2>Status Paket</h2>
                <ul>
                    <li><?= $pembeli->lacakPaket(); ?></li>
                    <li><?= $kurir->antarPaket(); ?></li>
                    <li>Status: <?= $paket->getStatus(); ?></li>
                    <li>Paket telah diterima</li>
                </ul>
            </div>

        <?php
        }
        ?>

    </div>

</body>

</html>