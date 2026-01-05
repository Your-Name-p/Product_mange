<?php

include "conn.php";

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    
    $name=$_POST["name"];
    $username=$_POST["user"];
    $email=$_POST["email"];
    $phone=$_POST["phone"];
    $password=password_hash($_POST["pass"],PASSWORD_DEFAULT);

    $sql=$con->prepare("insert into project (name,username,email,phone_number,password) values(?,?,?,?,?)");
    $sql->bind_param("sssis",$name,$username,$email,$phone,$password);
    if ($sql->execute()) {
        header("Location:login.php");
    }
   
   
}

?>



<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main class="card shadow bg-black mx-auto w-75 mt-5 p-3 text-light rounded">
            <form action="" method="post">
            <h1 class="text-center">Registration Page</h1>
         <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input 
                type="text"
                class="form-control"
                name="name"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
         </div>
         <div class="mb-3">
            <label for="" class="form-label">Username</label>
            <input 
                type="text"
                class="form-control"
                name="user"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
         </div>
         <div class="mb-3">
            <label for="" class="form-label">email</label>
            <input
                type="text"
                class="form-control"
                name="email"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
         </div>
         <div class="mb-3">
            <label for="" class="form-label">Phone Number</label>
            <input
                type="text"
                class="form-control"
                name="phone"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
         </div>
           <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input
                type="text"
                class="form-control"
                name="pass"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
         </div>
       <div class="text-center">
   <button type="submit" class="btn btn-primary p-2 ">Submit</button>
       </div>

       </form>
         
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
