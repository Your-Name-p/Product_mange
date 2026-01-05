<?php
session_start();
include "conn.php";

$data = $_GET["id"];
$sql =$con->prepare("select * from product where id =? ");
$sql->bind_param("i",$data);
$sql->execute();
$result = $sql->get_result();
$row=$result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    
    $name=$_POST['name'];
    $des=$_POST['des'];
    $price=$_POST['price'];
    $quantity=$_POST['quantity'];

    $sql = $con->prepare("UPDATE product set name=?,des=?,price=?,quantity=? WHERE id=?");
    $sql->bind_param("ssiii",$name,$des,$price,$quantity,$data);
    if($sql->execute()){
        header("location:dashboard.php");
    }
}
?>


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
            <nav
                class=" navbar navbar-expand-sm navbar-light bg-dark p-3  "
            >
                <div class="container ">
                    <a class="navbar-brand text-light "  href="#">Navbar</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                          

                             <li class="nav-item">
                                <a class="nav-link active text-info" href="Product.php" aria-current="page"
                                    >Hey, <?= $_SESSION["user"]  ?> </a>
                            </li>
                          
                        </ul>
                       
                     
                          <a
                            name=""
                            class="btn btn-outline-danger my-2 my-sm-0"
                            id=""
                            href="login.php"
                            role="button"
                            >Logout</a
                          >
                          
                    </div>
                </div>
            </nav>
            
        </header>
        <main class="card shadow bg-black mx-auto w-75 mt-5 p-3 text-light rounded">
            <form action="" method="post">
                <h1 class="text-center">Update Products</h1>
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        value="<?php echo $row['name']; ?>"
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <input
                        type="text"
                        class="form-control"
                        name="des"
                        id=""
                        value="<?php echo $row['des']; ?>"
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input
                        type="text"
                        class="form-control"
                        name="price"
                        id=""
                        value="<?php echo $row['price']; ?>"
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Quantity</label>
                    <input
                        type="text"
                        class="form-control"
                        name="quantity"
                        id=""
                        value="<?php echo $row['quantity']; ?>"
                        aria-describedby="helpId"
                        placeholder=""
                    />
                 </div>

                 <div class="text-center">
                    <button class="btn btn-primary p-2 rounded " type="submit">Submit</button>
                 </div>
                
            </form>
        </main>
        <footer>
            <div class="p-3 bg-dark text-light text-center mt-3 fw-bold">All rights are reserverd!</div>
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
