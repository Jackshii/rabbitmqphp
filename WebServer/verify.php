<?php
    session_start();

    if (isset($_SESSION['sessionToken'])) {
        header("Location: home.php");
        exit();
    }

    if (!isset($_SESSION['tempKey'])) {
        header("Location: login.php");
        exit();
    }

    require ('../path.inc');
    require ('../get_host_info.inc');
    require ('../rabbitMQLib.inc');
    require ('../errorLog.php');

    $message = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codeEntered = $_POST['2FAcode'] ?? '';

        if ($codeEntered === $_SESSION['2FAcode']) {
            $token = $_SESSION['tempKey'];
            $user = $_SESSION['tempUsername'];
            session_unset();
            session_regenerate_id(true);
            $_SESSION['sessionToken'] = $token;
            $_SESSION['username'] = $user;
            header("Location: home.php");
            exit();
        } else {
            frontendLogError("ERROR", "verify.php", "2FA verification failed");
            $message = "Failed";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>2FA Verification</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="d-flex flex-column min-vh-100">

        <!-- CARD BELOW -->
        <div class="container mt-5 mb-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-6 mt-5">
                    <div class="card rounded-0 mt-5">
                        <h3 class="card-header text-center">Enter 2FA Code Below</h3>
                        <div class="card-body">
                            <?php        
                                if ($message === "Failed") {
                            ?>
                                <div class="d-flex justify-content-center">
                                    <div class="alert alert-danger mt-3 text-center py-2 px-3 d-inline-block">Verification Failed, Try Again!</div>
                                </div>
                            <?php    
                                }
                            ?>
                            <form action="verify.php" method="POST">
                                <div class="mb-3">
                                    <label for="2FAcode" class="form-label">2FA Code</label>
                                    <input type="text" inputmode="numeric" name="2FAcode" maxlength="6" class="form-control" id="2FAcode" placeholder="123456" required>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary border-dark">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<?php require_once('../footer.php'); ?>