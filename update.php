<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update SCP Entry</title>
    <link rel="icon" type="image/png" href="images/SCP_LOGO_Clear.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #e9ecef;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 20px;
        }
        .main-canvas {
            background-color: #f8f9fa;
            width: 100%;
            max-width: 1140px;
            min-height: 90vh;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #dee2e6;
            box-shadow: inset 1px 1px 0px #ffffff, 0 10px 25px rgba(0,0,0,0.1);
            margin-bottom: 50px;
        }
        .nav-container {
            background-color: #000000;
            border-radius: 50px;
            padding: 5px 20px;
            display: flex;
            align-items: center;
            height: 55px;
            margin-bottom: 30px;
        }
        .static-group, .create-new-nav {
            display: flex;
            align-items: center;
            background-color: #000000;
            height: 100%;
            z-index: 100;
            position: relative;
        }
        .static-group { border-right: 1px solid #333; padding-right: 15px; margin-right: 5px; }
        .create-new-nav { margin-left: auto; padding-left: 15px; border-left: 1px solid #333; }
        .scrollable-links {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            flex-grow: 1;
            scrollbar-width: none;
        }
        .scrollable-links::-webkit-scrollbar { display: none; }
        .nav-item-wrapper { position: relative; display: inline-block; }
        .nav-link {
            color: #ffffff !important;
            font-family: 'Inter', sans-serif;
            margin-right: 8px;
            padding: 6px 15px !important;
            border-radius: 10px;
            display: inline-block;
            border: 1px solid transparent;
            white-space: nowrap;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .nav-link:hover { background-color: #002349; }
        .btn-dark-blue { background-color: #002349 !important; color: white !important; font-weight: 700; border: none; white-space: nowrap; }
        .form-card, form { position: relative; z-index: 1; }
        h1 { text-align: center; color: #002349; font-weight: 800; text-transform: uppercase; margin-bottom: 30px; border-bottom: 3px solid #002349; padding-bottom: 10px; }
        .form-card {
            background: #fff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 5px solid #002349;
            padding: 30px;
            max-width: 700px;
            margin: 0 auto;
        }
        .form-card label { font-weight: 600; color: #002349; margin-top: 15px; }
        .form-card .form-control { border-radius: 8px; padding: 10px; }
        .btn-back { background-color: #002349; color: white; border: none; border-radius: 50px; padding: 8px 40px; font-weight: 600; text-decoration: none; display: inline-block; white-space: nowrap; }
        .btn-back:hover { background-color: #003366; color: white; }
        .btn-submit { background-color: #002349; color: white; border: none; border-radius: 50px; padding: 10px 35px; font-weight: 700; width: 100%; }
        .btn-submit:hover { background-color: #003366; }

        @media (max-width: 768px) {
            .main-canvas { padding: 15px; }
            .nav-container { height: auto; min-height: 46px; padding: 4px 10px; border-radius: 30px; }
            .static-group { padding-right: 6px; margin-right: 3px; }
            .static-group .nav-link { padding: 4px 8px !important; font-size: 12px; }
            .scrollable-links .nav-link { padding: 5px 10px !important; font-size: 12px; }
            .create-new-nav .nav-link { padding: 4px 10px !important; font-size: 12px; }
            .form-card { padding: 20px; }
        }
        @media (max-width: 480px) {
            .main-canvas { padding: 10px; }
            .nav-container { padding: 3px 6px; min-height: 40px; border-radius: 20px; }
            .static-group .nav-link { padding: 3px 5px !important; font-size: 11px; }
            h1 { font-size: 1.2rem; }
            .form-card { padding: 15px; }
        }
    </style>
  </head>
  <body>
    <div class="main-canvas">
        <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            include "connection.php";
            $row = [];

            if(isset($_GET['update']))
            {
                $id = $_GET['update'];
                $recordID = $connection->prepare("select * from kenworth where id = ?");
                if(!$recordID)
                {
                    echo "<div class='alert alert-danger'>Error preparing record for updating.</div>";
                    exit;
                }
                $recordID->bind_param("i", $id);
                if($recordID->execute())
                {
                    echo "<div class='alert alert-success'>Record ready for updating.</div>";
                    $temp = $recordID->get_result();
                    $row = $temp->fetch_assoc();
                }
                else
                {
                    echo "<div class='alert alert-danger'>Error: {$recordID->error}</div>";
                }
            }
            
            if(isset($_POST['update']))
            {
                $update = $connection->prepare("update kenworth set model=?, tagline=?, content=?, image=? where id=?");
                $update->bind_param("ssssi", $_POST['model'], $_POST['tagline'], $_POST['content'], $_POST['image'], $_POST['id']);
                if($update->execute())
                {
                    echo "<div class='alert alert-success'>Record updated successfully</div>";
                    $result = $connection->query("SELECT * FROM kenworth");
                }
                else
                {
                    echo "<div class='alert alert-danger'>Error: {$update->error}</div>";
                }
            }
        ?>

        <div class="nav-container">
            <div class="static-group">
                <div class="nav-item-wrapper">
                    <a href="index.php" class="nav-link">Home</a>
                </div>
            </div>
            <div class="scrollable-links">
                <?php while($link = $result->fetch_assoc()): ?>
                    <div class="nav-item-wrapper">
                        <a href="index.php?link=<?php echo urlencode($link['model']); ?>" class="nav-link"><?php echo $link['model']; ?></a>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="create-new-nav">
                <a href="create.php" class="nav-link btn-dark-blue rounded-pill">+ New Entry</a>
            </div>
        </div>

        <h1>Update SCP Entry</h1>
        <div class="form-card">
            <form method="post" action="update.php">
                <input type="hidden" name="id" value="<?php echo isset($row['id']) ? $row['id'] : ''; ?>">

                <label for="model">SCP Designation:</label>
                <input id="model" type="text" name="model" placeholder="e.g. SCP-002" class="form-control" value="<?php echo isset($row['model']) ? $row['model'] : ''; ?>">

                <label for="tagline">Object Class:</label>
                <input id="tagline" type="text" name="tagline" placeholder="Safe / Euclid / Keter" class="form-control" value="<?php echo isset($row['tagline']) ? $row['tagline'] : ''; ?>">

                <label for="content">Description & Containment:</label>
                <textarea id="content" name="content" class="form-control" rows="5"><?php echo isset($row['content']) ? $row['content'] : ''; ?></textarea>

                <label for="image">Image Reference:</label>
                <input id="image" type="text" name="image" placeholder="images/scp_image.jpg..." class="form-control" value="<?php echo isset($row['image']) ? $row['image'] : ''; ?>">

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <a href="index.php" class="btn-back">Back to Archives</a>
                    <input type="submit" name="update" value="Update Entry" class="btn-submit" style="flex-grow: 1;">
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
