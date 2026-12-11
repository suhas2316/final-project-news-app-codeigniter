<section class="form-box">
    <h2>Create Your Account</h2>

    <?= validation_list_errors() ?>

    <form action="<?= site_url('register/create') ?>" method="post">
        <?= csrf_field() ?>

        <p>
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" value="<?= old('name') ?>" placeholder="Enter your name" required>
        </p>

        <p>
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="<?= old('email') ?>" placeholder="Enter your email" required>
        </p>

        <p>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Create a password (min 8 characters)" required>
        </p>

        <p>
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Enter password again" required>
        </p>

        <div class="form-actions">
            <button type="submit" class="btn-basic">CREATE ACCOUNT</button>
            <a href="<?= site_url('news') ?>" class="btn-basic">BACK</a>
        </div>
    </form>

    <p class="form-switch">
        Already have an account?
        <a href="<?= site_url('login') ?>">Login here</a>
    </p>
</section>
