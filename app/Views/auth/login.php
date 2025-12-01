<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="My Thai Trips">
    <meta name="keywords" content="my thai trips">
    <meta name="author" content="My Thai Trips">
    
    <!-- Title -->
    <title>My Thai Trips - Admin Login</title>

    <!-- Styles -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
    <link href="<?php echo base_url(); ?>admin_layout/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>admin_layout/assets/plugins/perfectscroll/perfect-scrollbar.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>admin_layout/assets/plugins/pace/pace.css" rel="stylesheet">

    
    <!-- Theme Styles -->
    <link href="<?php echo base_url(); ?>admin_layout/assets/css/main.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>admin_layout/assets/css/custom.css" rel="stylesheet">

    <link href="<?php echo base_url(); ?>admin_layout/assets/css/toastr.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>admin_layout/assets/css/sweetalert2.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>admin_layout/assets/images/neptune.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>admin_layout/assets/images/neptune.png" />


</head>
<body>
    <div class="app app-auth-sign-in align-content-stretch d-flex flex-wrap justify-content-end">
        <div class="app-auth-background">

        </div>
        <div class="app-auth-container">
            <div class="logo">
                <a href="index.html">My Thai Trips</a>
            </div>
            <p class="auth-description">Please sign-in to your account and continue to the dashboard.</p>

            <form id="loginForm">
                <div class="auth-credentials m-b-xxl">
                    <label for="signInEmail" class="form-label">Email address</label>
                    <input type="email" class="form-control m-b-md" name="email" id="email" aria-describedby="signInEmail" placeholder="example@neptune.com">

                    <label for="signInPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" aria-describedby="signInPassword" placeholder="">
                </div>

                <div class="auth-submit">
                    <button class="btn btn-primary" type="submit">Sign In</button>
                    <a href="#" class="auth-forgot-password float-end">Forgot password?</a>
                </div>
            </form>   
            
        </div>
    </div>
    
    <!-- Javascripts -->
    <script src="<?php echo base_url(); ?>admin_layout/assets/plugins/jquery/jquery-3.5.1.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/plugins/perfectscroll/perfect-scrollbar.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/plugins/pace/pace.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/js/main.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/js/custom.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/js/sweetalert2.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/js/toastr.min.js"></script>
    <script src="<?php echo base_url(); ?>admin_layout/assets/js/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    $('#loginForm').validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
            }
        },
        messages: {
            email: {
                required: "Email is required",
                email: "Please enter a valid email"
            },
            password: {
                required: "Password is required",
                minlength: "Password must be at least 6 characters"
            }
        },
        submitHandler: function (form) {
            const formData = new FormData(form);

            Swal.fire({
                title: 'Signing in...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: base_url + 'auth/check',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        toastr.success(res.message);
                        setTimeout(() => {
                            window.location.href = res.redirect;
                        }, 1000);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong. Please try again.');
                }
            });
        }
    });
});
</script>



</body>
</html>