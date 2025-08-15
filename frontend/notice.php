<?php
include('../includes/db.php'); // DB কানেকশন
$stmt = $conn->prepare("SELECT * FROM notices ORDER BY created_at DESC");
$stmt->execute();
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>





    <div class="row">
        <?php foreach ($notices as $notice): ?>
            <div class="col-12">
                
                    <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();">
                        <?= htmlspecialchars($notice['description']) ?>
                    </marquee>
                
            </div>
        <?php endforeach; ?>
    </div>






