Ini adalah halaman index.php
<?php
echo "Halo, Dunia";
?> 

<table class="table table-bordered table-strlped">
<table border="l">
    
    <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Jenis Kelamin</th>
          <th>No Handphone</th>
          <th>Aksi  </th>
               
                </tr>
 <?php
   include "koneksi.php";
    $sqlt = mysqli_query($koneksi, "SELECT * FROM data_diri");
    $no = 1;
    while($data = mysqli_fetch_array($sqlt)){
      echo "<tr>
      <td>".$no++."</td>
      <td>".$data['nama']."</td>
      <td>".$data['alamat']."</td>
      <td>".$data['jk']."</td>
      <td>".$data['nope']."</td>

      </tr>";
    }
?>
</table>

