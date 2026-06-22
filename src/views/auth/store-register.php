<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Store - Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/pages/auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Register Your Store</h2>
                <p>Set up your store on Nimonspedia</p>
            </div>

            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="flash-message flash-error">
                    <?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <form action="/register/store" method="POST">
                <!-- Hidden fields for user data -->
                <input type="hidden" name="user_name" value="<?php echo htmlspecialchars($_SESSION['temp_user_data']['name'] ?? ''); ?>">
                <input type="hidden" name="user_email" value="<?php echo htmlspecialchars($_SESSION['temp_user_data']['email'] ?? ''); ?>">
                <input type="hidden" name="user_password" value="<?php echo htmlspecialchars($_SESSION['temp_user_data']['password'] ?? ''); ?>">
                <input type="hidden" name="user_address" value="<?php echo htmlspecialchars($_SESSION['temp_user_data']['address'] ?? ''); ?>">

                <div class="form-group">
                    <label for="store_name">Store Name</label>
                    <input type="text" id="store_name" name="store_name" class="form-control" required 
                           placeholder="Enter your store name">
                </div>

                <div class="form-group">
                    <label for="store_description">Store Description</label>
                    <textarea id="store_description" name="store_description" class="form-control" required
                              placeholder="Tell us about your store" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="store_address">Store Address</label>
                    <textarea id="store_address" name="store_address" class="form-control" required
                              placeholder="Enter your store's physical address" rows="3"></textarea>
                </div>

                <button type="submit" class="auth-button">Create Store & Complete Registration</button>
            </form>

            <div class="auth-footer">
                <p><a href="/register">Back to User Registration</a></p>
            </div>
        </div>
    </div>
</body>
</html>