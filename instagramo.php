<?php include 'header.php'; ?>
    <main>
        <h2>Instagram</h2>
        <div class="row">
            <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                <?php
                echo "<br><img src='../upload/Convocados-BsAs-feed.png' class='w-100 shadow-1-strong rounded mb-4'>";
                ?>

                <?php
                echo "<br><img src='../upload/Lista-convocados-BsAs-2010.png' class='w-100 shadow-1-strong rounded mb-4'>";
                ?>

            <?php
                if (isset($_FILES["file"])){
                    if(file_exists("upload/" . $_FILES["file"]["name"]))
                    {
                        echo $_FILES["file"]["name"] . " ya existe. ";
                    }
                    else
                    {
                        move_uploaded_file($_FILES["file"]["tmp_name"],
                            "upload/" . $_FILES["file"]["name"]);
                        echo "<br><img src='upload/" . $_FILES["file"]["name"] . "' class='w-100 shadow-1-strong rounded mb-4'>";
                    }
                }
                ?>
            </div>
        </div>
        <div>
            <h3>Subi tu foto</h3>
        </div>
        <form action="instagramo.php" method="post" enctype="multipart/form-data">
            <input TYPE="file" NAME="file">
            <input TYPE="submit" VALUE="Enviar">
        </form>
    </main>

<?php include 'footer.php'; ?>