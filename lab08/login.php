<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Login Page</title>
    </head>
    <body>
        <?php
            include 'header.inc';
        ?>
        <form method="post" action="login2.php">
            <p>                 
              Username: <input type="text" name="username" id="username"/>
            </p>

            <p>
                Password: <input type="text" name="password" id="password"/>
            </p>

            <input type="submit" value="Submit Now">
            <input type="reset" value="Clear Form">
        </form>
        <?php
            include 'footer.inc';
        ?>
    </body>
</html>