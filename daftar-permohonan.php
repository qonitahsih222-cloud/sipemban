 <!-- Banner Utama -->
        <div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="fw-bold text-success mb-1">Daftar Permohonan</h3>
                    <p class="text-muted mb-0">Berikut detail pengajuan</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button type="button" onclick="history.back()" class="btn btn-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalPengajuan">
                        <i class="fa fa-home me-1"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
			
      

	  <!-- Tabel Riwayat Status Pengajuan -->
        <div class="card card-custom bg-white p-4">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Riwayat Pengajuan</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. </th>
                            <th>Tanggal</th>
                            <th>Program Bantuan</th>
                            <th>Nominal Diajukan</th>
                            <th>Status Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

						
						<?php
						$no=null;
						while($baris=mysqli_fetch_array($result,MYSQLI_ASSOC)){
							$no++;
							
							echo '<tr>
								 <td>'.$no.'</td>
								 <td>'.$baris['tanggal'].'</td>
								 <td>'.$baris['kategori_bantuan'].'</td>
								 <td>'.$baris['nominal_permohonan'].'</td>
								 <td>'.$baris['status'].'</td>
							
							 <td>
                                <a href="dashboard.php?page=detail&id='.$baris['id_pengajuan'].'" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Lihat Detail">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
							</tr>';
						}
						?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
	
	