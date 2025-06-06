
<!-- <footer class="footer">
    <div class="container-fluid col-sm-12 ">
        <div class="row">
            <div class="col-sm-6">
                <script>document.write(new Date().getFullYear())</script> © TPC
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Design & Develop by Paryag Bansal, Mayank, Nilesh
                </div>
            </div>
        </div>
    </div>
</footer> -->
<!-- footer -->
<footer class="footer h-auto">
    <div class="container-fluid">
        <div class="row ">
            <div class="col-lg-12">
                <div class="text-start">
                    <p class="mb-1 text-muted">&copy;TPC 2025
                        <br>Designed & Developed by Paryag Bansal, Mayank, Nilesh
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
        <!-- end Footer -->
        <!-- end main content-->

        </div>
    </div>
        <!--start back-to-top-->
        <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
            <i class="ri-arrow-up-line"></i>
        </button>
        <!--end back-to-top-->

        <!--preloader-->
        <div id="preloader">
            <div id="status">
                <div class="spinner-border text-primary avatar-sm" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>

<!-- JAVASCRIPT -->
<script src="<?=base_url()?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?=base_url()?>assets/libs/node-waves/waves.min.js"></script>
    <script src="<?=base_url()?>assets/libs/feather-icons/feather.min.js"></script>
    <script src="<?=base_url()?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="<?=base_url()?>assets/js/plugins.js"></script>

<!-- dropzone min -->
<script src="<?=base_url()?>assets/libs/dropzone/dropzone-min.js"></script>
<!-- filepond js -->
<script src="<?=base_url()?>assets/libs/filepond/filepond.min.js"></script>
<script src="<?=base_url()?>assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js"></script>
<script src="<?=base_url()?>assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js"></script>
<script src="<?=base_url()?>assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js"></script>
<script src="<?=base_url()?>assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js"></script>

<script src="<?=base_url()?>assets/js/pages/form-file-upload.init.js"></script>

<!--Swiper slider js-->
<script src="<?=base_url()?>assets/libs/swiper/swiper-bundle.min.js"></script>
<!-- App js -->
<script src="<?=base_url()?>assets/js/app.js"></script>
<script>
    function updateClock() {
  // Get the current time
  var currentTime = new Date();
  
  // Format the time as HH:MM:SS
  var hours = currentTime.getHours();
  var minutes = currentTime.getMinutes();
  var seconds = currentTime.getSeconds();
  
  // Pad the hours, minutes, and seconds with leading zeros if necessary
  hours = (hours < 10 ? "0" : "") + hours;
  minutes = (minutes < 10 ? "0" : "") + minutes;
  seconds = (seconds < 10 ? "0" : "") + seconds;
  
  // Display the time
  document.getElementById("clock").innerHTML = hours + ":" + minutes + ":" + seconds;
  
  // Update the clock every second
  setTimeout(updateClock, 50);
}

// Call the updateClock function to start the clock
updateClock();
</script>
</body>

</html>