<section class="form-box">
    <h2>Login to Your Account</h2>

    <?= validation_list_errors() ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>

        <p>
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="Enter your email" required>
        </p>

        <p>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </p>

        <div class="form-actions">
            <button type="submit" class="btn-basic">LOGIN</button>
            <a href="<?= site_url('news') ?>" class="btn-basic">BACK</a>
        </div>
    </form>

    <p class="form-switch">
        Don't have an account?
        <a href="<?= site_url('register') ?>">Create Account</a>
    </p>
</section>
