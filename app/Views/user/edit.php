<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header bg-warning">
        <h3>Edit User</h3>
    </div>

    <div class="card-body">

        <form action="<?= base_url('user/update/'.$user['id_user']) ?>"
              method="post">

            <div class="form-group">

                <label>Nama</label>

                <input type="text"
                       value="<?= $user['nama'] ?>"
                       class="form-control"
                       readonly>

            </div>

            <div class="form-group">

                <label>Email</label>

                <input type="email"
                       value="<?= $user['email'] ?>"
                       class="form-control"
                       readonly>

            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role"
                        class="form-control">

                    <option value="admin"
                    <?= $user['role']=='admin'?'selected':'' ?>>
                        Admin
                    </option>

                    <option value="member"
                    <?= $user['role']=='member'?'selected':'' ?>>
                        Member
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                        class="form-control">

                    <option value="aktif"
                    <?= $user['status']=='aktif'?'selected':'' ?>>
                        Aktif
                    </option>

                    <option value="nonaktif"
                    <?= $user['status']=='nonaktif'?'selected':'' ?>>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="<?= base_url('user') ?>"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<?= $this->endSection() ?>