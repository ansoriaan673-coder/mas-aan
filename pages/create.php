<?php

?>
<section aria-label="fitur utama">
    <div class="row 9-4">
        <div class="card card-primary card-outline">
            <form method="POST" action="index.php?page=create">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama_depan" class="form-label">Nama Depan</label>
                        <input type="text" name="first_name" class="form-control" id="nama_depan" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_belakang" class="form-label">Nama Belakang</label>
                        <input type="text" name="last_name" class="form-control" id="nama_belakang" required>
                    </div>
                    <div class="input-group mb-3">
                        <select class="form-control" name="gender" id="jenis_kelamin" req"uired>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3 from-check">
                        <select class="from-control" id="prodi" name="prodi_id">
                            <option value="">pilih prodi</aption>
                            <option value="1">teknik informatika</option>
                            <option value="2">aiatem informasi</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" name="submit" class="btn btn-primary">submit</button>
                </div>
            </form>
        </div>
    </div>
</action>
                    