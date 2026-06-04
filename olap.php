<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'OLAP Mondrian Analysis';
include 'includes/header.php';
?>

<div style="margin-bottom: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
    <h2 style="color: #667eea; margin-bottom: 10px;">
        <i class="fas fa-cube"></i> Interactive OLAP Analysis
    </h2>
    <p style="color: #666;">
        Explore multidimensional data using Mondrian OLAP cube. Use the pivot table below to perform slice, dice, roll-up, and drill-down operations.
    </p>
</div>

<div class="olap-container" id="olapContainer">
    <button class="fullscreen-btn" id="fullscreenBtn" title="Toggle Fullscreen">
        <i class="fas fa-expand"></i>
    </button>
    <iframe src="http://localhost:8080/mondrian/fpdwo.jsp" title="Mondrian OLAP"></iframe>
</div>

<div style="margin-top: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
    <h3 style="color: #764ba2; margin-bottom: 15px;">
        <i class="fas fa-info-circle"></i> OLAP Operations Guide
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
            <h4 style="color: #667eea; margin-bottom: 10px;">
                <i class="fas fa-level-down-alt"></i> Drill-Down
            </h4>
            <p style="font-size: 14px; color: #666;">
                Click on dimension members to see more detailed data (e.g., Year → Quarter → Month)
            </p>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
            <h4 style="color: #667eea; margin-bottom: 10px;">
                <i class="fas fa-level-up-alt"></i> Roll-Up
            </h4>
            <p style="font-size: 14px; color: #666;">
                Navigate back to higher levels of aggregation for summary views
            </p>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
            <h4 style="color: #667eea; margin-bottom: 10px;">
                <i class="fas fa-cut"></i> Slice & Dice
            </h4>
            <p style="font-size: 14px; color: #666;">
                Filter specific dimension values or rearrange dimensions for different perspectives
            </p>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
            <h4 style="color: #667eea; margin-bottom: 10px;">
                <i class="fas fa-arrows-alt"></i> Pivot
            </h4>
            <p style="font-size: 14px; color: #666;">
                Rotate axes to view data from different angles and compare measures
            </p>
        </div>
    </div>
</div>

<script>
    // Fullscreen toggle functionality
    const fullscreenBtn = document.getElementById('fullscreenBtn');
    const olapContainer = document.getElementById('olapContainer');

    fullscreenBtn.addEventListener('click', function() {
        if (!document.fullscreenElement) {
            // Enter fullscreen
            if (olapContainer.requestFullscreen) {
                olapContainer.requestFullscreen();
            } else if (olapContainer.webkitRequestFullscreen) { // Safari
                olapContainer.webkitRequestFullscreen();
            } else if (olapContainer.msRequestFullscreen) { // IE11
                olapContainer.msRequestFullscreen();
            }
        } else {
            // Exit fullscreen
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) { // Safari
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { // IE11
                document.msExitFullscreen();
            }
        }
    });

    // Update button icon when fullscreen changes
    document.addEventListener('fullscreenchange', updateFullscreenButton);
    document.addEventListener('webkitfullscreenchange', updateFullscreenButton);
    document.addEventListener('msfullscreenchange', updateFullscreenButton);

    function updateFullscreenButton() {
        const icon = fullscreenBtn.querySelector('i');
        if (document.fullscreenElement) {
            icon.className = 'fas fa-compress';
            fullscreenBtn.title = 'Exit Fullscreen';
        } else {
            icon.className = 'fas fa-expand';
            fullscreenBtn.title = 'Toggle Fullscreen';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>