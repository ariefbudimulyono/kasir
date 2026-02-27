<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Koleksi Figure Anime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fbc2eb, #a6c1ee);
            font-family: 'Poppins', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        h2 {
            text-align: center;
            font-weight: 700;
            color: #ff5c8d;
            text-shadow: 1px 1px #fff;
        }
        .table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .btn-edit {
            background-color: #4c8dff;
            color: #fff;
        }
        .btn-save {
            background-color: #28a745;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🧸 Daftar Produk yang Dijual</h2>
    <table class="table table-bordered text-center mt-4">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="produkTable">
            <tr>
                <td>1</td>
                <td>Figure Sorasaki Hina</td>
                <td contenteditable="false">250000</td>
                <td contenteditable="false">10</td>
                <td>
                    <button class="btn btn-sm btn-edit" onclick="editRow(this)">Edit</button>
                    <button class="btn btn-sm btn-save d-none" onclick="saveRow(this)">Simpan</button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Figure Mikasa Ackerman</td>
                <td contenteditable="false">300000</td>
                <td contenteditable="false">5</td>
                <td>
                    <button class="btn btn-sm btn-edit" onclick="editRow(this)">Edit</button>
                    <button class="btn btn-sm btn-save d-none" onclick="saveRow(this)">Simpan</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
function editRow(button) {
    let row = button.closest("tr");
    let cells = row.querySelectorAll("td[contenteditable]");
    cells.forEach(cell => cell.contentEditable = "true");
    row.querySelector(".btn-edit").classList.add("d-none");
    row.querySelector(".btn-save").classList.remove("d-none");
}

function saveRow(button) {
    let row = button.closest("tr");
    let cells = row.querySelectorAll("td[contenteditable]");
    cells.forEach(cell => cell.contentEditable = "false");

    // (opsional) kirim data ke server via AJAX
    // let data = {
    //     nama: row.cells[1].innerText,
    //     harga: row.cells[2].innerText,
    //     stok: row.cells[3].innerText
    // };
    // console.log('Data disimpan:', data);

    row.querySelector(".btn-edit").classList.remove("d-none");
    row.querySelector(".btn-save").classList.add("d-none");
    alert("Perubahan disimpan!");
}
</script>
</body>
</html>
