<div class="card narrow">
    <h1><?= e($judul) ?></h1>
    <form method="post">
        <?= csrf_field() ?>
        <label>Email <input type="email" name="email" value="<?= e(input('email')) ?>" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <button>Masuk</button>
    </form>
