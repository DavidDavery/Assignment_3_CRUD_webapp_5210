<?php
// 1. Error Reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Database Connection
include "connection.php";

// 3. Bulk Delete Logic (Using JS Redirect to bypass Header errors)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ids'])) {
    $ids = explode(',', $_POST['delete_ids']);
    foreach ($ids as $id) {
        $stmt = $connection->prepare("DELETE FROM kenworth WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    // JS Redirect works even if there's a space at the top of the file
    echo "<script>window.location.href='/CRUD_ALPHA/index.php';</script>";
    exit();
}

// 4. Default Navigation Data (Prevents the 'foreach' loop from crashing)
$result = $connection->query("SELECT * FROM kenworth");

// 5. Search Logic (Overrides $result if searching)
if(isset($_GET['q'])) {
    $search = "%" . $_GET['q'] . "%";
    $stmt = $connection->prepare("SELECT * FROM kenworth WHERE model LIKE ?");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SCP Foundation Archives</title>
    <link rel="icon" type="image/png" href="images/SCP_LOGO_Clear.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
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
        position: relative;
        z-index: 1;
    }

    /* Navbar Layer 1: The Black Background */
    .nav-container {
        background-color: #000000;
        border-radius: 50px;
        padding: 5px 20px;
        display: flex;
        align-items: center;
        height: 55px;
        margin-bottom: 20px;
        position: relative;
        z-index: 10; 
        overflow: visible; 
    }

    /* Fixed Shields: Stays on top to hide scrolling items */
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

    /* Scroll Zone */
    .scrollable-links {
        display: flex;
        overflow-x: auto;
        overflow-y: visible !important; 
        white-space: nowrap;
        flex-grow: 1;
        scrollbar-width: none;
        padding: 0 0 250px 0; /* Vertical room for popups */
        margin: 0 0 -250px 0;
        z-index: 20;
    }
    .scrollable-links::-webkit-scrollbar { display: none; }

    /* THE FIX: 50px spacers at start and end of scroll list */
    .scrollable-links::before, .scrollable-links::after {
        content: '';
        display: block;
        min-width: 60px;
        height: 1px;
    }

    .nav-item-wrapper { position: relative; display: inline-block; }

    /* Navbar Layer 3: The Button Text (Highest) */
    .nav-link {
        color: #ffffff !important;
        font-family: 'Inter', sans-serif;
        margin-right: 8px;
        padding: 6px 15px !important;
        border-radius: 10px;
        display: inline-block;
        transition: transform 0.1s ease-out;
        border: 1px solid transparent;
        white-space: nowrap;
        text-decoration: none;
        position: relative; 
        z-index: 60; /* Above popup */
    }

    .nav-link:hover { background-color: #002349; box-shadow: inset 0 2px 4px rgba(0,0,0,0.3); }
    .nav-link.selected { background-color: #dc3545 !important; border: 1px solid white; }

    /* Navbar Layer 2: The Popup (Middle) */
    .hover-popup {
        position: absolute;
        top: 35px; /* Partially overlays the black bar */
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: white;
        border-radius: 12px;
        padding: 12px;
        box-shadow: none; 
        display: none;
        width: 190px;
        text-align: center;
        border: 2px solid #dee2e6;
        pointer-events: none;
        z-index: 40; /* Above bar background, below text */
    }
    
    .nav-item-wrapper:hover .hover-popup { display: block; }

    .hover-popup img { 
        width: 100%; 
        height: auto;
        border-radius: 6px; 
        margin-bottom: 5px; 
        display: block;
    }
    .hover-popup span { font-weight: 800; color: #002349; font-size: 0.9rem; }

    /* General Styles */
    .btn-dark-blue { background-color: #002349 !important; color: white !important; font-weight: 700; border: none; white-space: nowrap; }
    #bulkDeleteBtn { display: none; background-color: #dc3545; color: white; border: none; border-radius: 50px; padding: 5px 20px; margin-right: 10px; font-weight: bold; }

    .info-icon {
        display: inline-block;
        width: 20px; height: 20px;
        background: #002349;
        color: white;
        border-radius: 50%;
        text-align: center;
        line-height: 20px;
        font-size: 12px;
        cursor: help;
        margin-left: 5px;
        font-family: 'Inter', sans-serif;
    }

    h1, h2, h4 { text-align: center; color: #002349; width: 100%; }
    h1 { font-weight: 800; text-transform: uppercase; margin-bottom: 30px; }
    body:not(.is-link-page) h1 { border-bottom: 3px solid #002349; }
    body:not(.is-link-page) .card { border-top: 5px solid #002349; }
    .card { border: none; border-radius: 15px; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }

    .search-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 30000; align-items: center; justify-content: center; }
    .search-overlay:target { display: flex; }
    .search-modal { background: #f8f9fa; padding: 40px; border-radius: 15px; width: 90%; max-width: 500px; border: 1px solid #dee2e6; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; text-decoration: none; color: #333; }

    /* === MOBILE FIX: Keep scrollable tabs visible === */
    @media (max-width: 768px) {
        body { padding-top: 10px; }
        .main-canvas { padding: 12px; border-radius: 10px; }
        .nav-container {
            height: auto;
            min-height: 46px;
            padding: 4px 10px;
            border-radius: 30px;
        }
        .static-group { padding-right: 6px; margin-right: 3px; }
        .static-group .nav-link {
            padding: 4px 8px !important;
            margin-right: 3px;
            font-size: 12px;
        }
        .static-group .nav-item-wrapper .nav-link { padding: 4px 6px !important; }
        .info-icon { width: 16px; height: 16px; line-height: 16px; font-size: 10px; margin-left: 2px; }
        .search-trigger { font-size: 14px; }
        .create-new-nav { padding-left: 6px; }
        .create-new-nav .nav-link { padding: 4px 10px !important; font-size: 12px; }
        .scrollable-links { padding: 0 0 200px 0; margin: 0 0 -200px 0; }
        .scrollable-links .nav-link {
            padding: 5px 10px !important;
            margin-right: 4px;
            font-size: 12px;
        }
        .scrollable-links::before, .scrollable-links::after { min-width: 20px; }
        h1 { font-size: 1.3rem; margin-bottom: 15px; }
    }

    @media (max-width: 480px) {
        .main-canvas { padding: 8px; }
        .nav-container {
            padding: 3px 6px;
            min-height: 40px;
            border-radius: 20px;
        }
        .static-group { padding-right: 4px; margin-right: 2px; }
        .static-group .nav-link {
            padding: 3px 5px !important;
            font-size: 11px;
        }
        .search-trigger { font-size: 12px; }
        .info-icon { width: 14px; height: 14px; line-height: 14px; font-size: 8px; }
        .create-new-nav { padding-left: 4px; }
        .create-new-nav .nav-link { padding: 3px 8px !important; font-size: 11px; }
        .scrollable-links { padding: 0 0 160px 0; margin: 0 0 -160px 0; }
        .scrollable-links .nav-link {
            padding: 4px 7px !important;
            margin-right: 3px;
            font-size: 11px;
        }
        .scrollable-links::before, .scrollable-links::after { min-width: 10px; }
        h1 { font-size: 1rem; }
    }
</style>





<body class="container <?php if(isset($_GET['link'])) echo 'is-link-page'; ?>">
    <div class="main-canvas">
      

        <!-- SEARCH POPUP (Pure CSS - No JS) -->
        <div id="searchWindow" class="search-overlay">
            <div class="search-modal">
                <a href="#" class="close-btn">×</a>
                <h4>Search SCP Entries</h4>
                <form action="index.php" method="GET" style="margin-top: 20px;">
                    <input type="text" name="q" class="form-control" placeholder="Enter SCP designation..." required style="margin-bottom: 15px; padding: 10px; border-radius: 8px; width: 100%; border: 1px solid #ccc;">
                    <button type="submit" class="btn btn-dark-blue" style="width: 100%; border-radius: 8px; padding: 10px;">Search Archive</button>
                </form>
            </div>
        </div>

        <!-- NAVIGATION BAR -->
        <div class="nav-container">
            <div class="static-group">
                <!-- Trigger opens the CSS #searchWindow -->
                <a href="#searchWindow" class="search-trigger" style="text-decoration: none;">🔍</a>
                
                <div class="nav-item-wrapper">
                    <a href="index.php" class="nav-link">Home</a>
                </div>
                <!-- Info Icon for Shift+Click Instruction -->
                <span class="info-icon" title="Shift + Click to select multiple items for deletion">i</span>
            </div>

            <!-- Scrollable SCP Links -->
            <div class="scrollable-links" id="navScroll">
                <?php foreach($result as $link): ?>
                    <div class="nav-item-wrapper">
                        <a href="index.php?link=<?php echo urlencode($link['model']); ?>" 
                           class="nav-link magnetic selectable-truck" 
                           data-id="<?php echo $link['id']; ?>">
                            <?php echo $link['model']; ?>
                        </a>
                        <div class="hover-popup">
                            <img src="<?php echo $link['image']; ?>" alt="SCP Image">
                            <span><?php echo $link['model']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="create-new-nav">
                
                <a href="create.php" class="nav-link btn-dark-blue rounded-pill">+ New Entry</a>
            </div>
        </div>

        <!-- MAIN TITLE (Hidden on Entry Pages) -->
        <?php if(!isset($_GET['link'])): ?>
            <h1>SCP Foundation Archives</h1>
        <?php endif; ?>

        <!-- CONTENT AREA -->
        <div>
            <?php
            // TRUCK ENTRY VIEW
            if(isset($_GET['link'])) {
                $model = $_GET['link'];
                $stmt = $connection->prepare("select * from kenworth where model = ?");
                $stmt->bind_param("s", $model);
                
                if($stmt->execute()) {
                    $res = $stmt->get_result();
                    if($res->num_rows > 0) {
                        $row = $res->fetch_assoc();
                        $array = [
                            'id' => $row['id'],
                            'model' => htmlspecialchars($row['model']),
                            'tagline' => htmlspecialchars($row['tagline']),
                            'image' => htmlspecialchars($row['image']),
                            'content' => $row['content'],
                        ];
                        $update = "update.php?update=" . $array['id'];
                        $delete = "index.php?delete=" . $array['id'];
                        $desc = $array['content'] ?: 'No description available.';

                        echo "
                            <div class='card card-body shadow-sm mb-3'>
                                <h2 class='card-title' style='text-align: center;'>{$array['model']}</h2>
                                <h4 style='text-align: center; color: #6c757d; font-style: italic;'>{$array['tagline']}</h4>
                                <p class='text-center'><img src='{$array['image']}' class='img-fluid' style='max-height:450px; margin: 20px auto;' onerror=\"this.style.display='none'\"></p>
                                <div class='p-4' style='text-align: center; max-width: 800px; margin: 0 auto;'>{$desc}</div>
                                <p class='text-center' style='display: flex; justify-content: center; gap: 10px; margin-top: 65px;'>
                                    <a href='{$update}' class='btn btn-info px-4 rounded-pill'>Update Record</a>
                                    <a href='{$delete}' class='btn btn-warning px-4 rounded-pill'>Delete Record</a>
                                </p>
                            </div>";
                    }
                }
                $stmt->close();
            } 
            // 2. HOME PAGE VIEW
    else {
        echo "
            <div class='text-center'>
                <p class='fw-bold text-uppercase' style='color: #002349;'>Welcome, O5 Council Member</p>
                <img src='images/SCP_LOGO_Clear.png' alt='Logo' style='max-width:300px; margin-bottom:40px; box-shadow: none;'>
                <br>
                <!-- Create Button -->
                <a href='create.php' class='btn btn-lg btn-dark-blue text-white rounded-pill shadow px-5 mb-3' style='display:inline-block;'>+ New SCP Entry</a>
                
                <br>
    
                <!-- Bulk Delete Button (Matches size/style of Create button but Red) -->
                <form action='index.php' method='POST' id='bulkDeleteForm' style='display:inline-block;'>
                    <input type='hidden' name='delete_ids' id='deleteIdsInput'>
                    <button type='submit' id='bulkDeleteBtn' class='btn btn-lg btn-danger text-white rounded-pill shadow px-5' style='display:none; background-color: #dc3545; border: none; font-weight: 700;'>
                        Purge Selected Records
                    </button>
                </form>
            </div>";
    }

            // INDIVIDUAL DELETE ALERT
            if(isset($_GET['delete'])) {
                $delID = $_GET['delete'];
                $delete = $connection->prepare("delete from kenworth where id=?");
                $delete->bind_param("i", $delID);
                if($delete->execute()) {
                    echo "<div class='alert alert-warning mt-3'>Record Deleted Successfully.</div>";
                }
                $delete->close();
            }
            ?>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script>
        // 1. Mouse Wheel Horizontal Scroll
        const scrollContainer = document.getElementById("navScroll");
        scrollContainer.addEventListener("wheel", (e) => {
            e.preventDefault();
            scrollContainer.scrollLeft += e.deltaY;
        });

        // 2. Shift + Click Multi-Select Logic
        let selectedIds = [];
        const deleteBtn = document.getElementById('bulkDeleteBtn');
        const idsInput = document.getElementById('deleteIdsInput');
        
        document.querySelectorAll('.selectable-truck').forEach(link => {
            link.addEventListener('click', function(e) {
                if (e.shiftKey) {
                    e.preventDefault(); // Stop navigation
                    const id = this.getAttribute('data-id');
                    
                    if (selectedIds.includes(id)) {
                        selectedIds = selectedIds.filter(i => i !== id);
                        this.classList.remove('selected');
                    } else {
                        selectedIds.push(id);
                        this.classList.add('selected');
                    }
        
                    // Safety check: only update the button if we are on the Home page where it exists
                    if (deleteBtn) {
                        if (selectedIds.length > 0) {
                            deleteBtn.style.display = 'inline-block';
                            deleteBtn.innerText = "Delete " + selectedIds.length + " Selected Records";
                            idsInput.value = selectedIds.join(',');
                        } else {
                            deleteBtn.style.display = 'none';
                        }
                    }
                }
            });
        });
        
        // 3. Confirm Bulk Delete
        const bulkForm = document.getElementById('bulkDeleteForm');
        if (bulkForm) {
            bulkForm.onsubmit = function() {
                return confirm("Are you sure you want to permanently delete these " + selectedIds.length + " items?");
            };
        }

        // 4. Magnetic Effect
        const items = document.querySelectorAll('.magnetic');
        items.forEach(el => {
            el.addEventListener('mousemove', (e) => {
                const rect = el.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2.5;
                const y = e.clientY - rect.top - rect.height / 2.5;
                el.style.transform = `translate(${x * 0.5}px, ${y * 0.5}px)`;
            });
            el.addEventListener('mouseleave', () => { el.style.transform = `translate(0, 0)`; });
        });
    </script>
    <script src="https://jsdelivr.net"></script>
    
</body>
</html>
