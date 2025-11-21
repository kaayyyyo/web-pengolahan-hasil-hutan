<div
      class="container-fluid bg-light text-black-100 py-2 px-0 d-none d-lg-block"
    >
      <div class="row gx-0 align-items-center">
        <div class="col-lg-7 px-5 text-start">
          <div class="h-100 d-inline-flex align-items-center me-4">
            <small class="fa fa-phone-alt me-2"></small>
            <small>081234567890</small>
          </div>
          <div class="h-100 d-inline-flex align-items-center me-4">
            <small class="far fa-envelope-open me-2"></small>
            <small>elas@gmail.com</small>
          </div>
          {{-- <div class="h-100 d-inline-flex align-items-center me-4">
            <small class="far fa-clock me-2"></small>
            <small>Mon - Fri : 09 AM - 09 PM</small>
          </div> --}}
          <div class="h-100 d-inline-flex align-items-center me-4">
            <div class="time-info">
                <small class="far fa-clock me-2"></small>
                <small id="time"></small>
            </div>
        </div>
        </div>
        <div class="col-lg-5 px-5 text-end">
          <div class="h-100 d-inline-flex align-items-center">
            <a class="text-black-100 ms-4" href=""
              ><i class="fab fa-facebook-f"></i
            ></a>
            <a class="text-black-100 ms-4" href=""
              ><i class="fab fa-twitter"></i
            ></a>
            <a class="text-black-100 ms-4" href=""
              ><i class="fab fa-linkedin-in"></i
            ></a>
            <a class="text-black-100 ms-4" href=""
              ><i class="fab fa-instagram"></i
            ></a>
          </div>
        </div>
      </div>
    </div>

    <script>
      function updateTime() {
          const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
          const date = new Date();
          const day = days[date.getDay()];
          const hours = date.getHours().toString().padStart(2, '0');
          const minutes = date.getMinutes().toString().padStart(2, '0');
          const timeString = `${day} : ${hours} AM`; // Adjust this format as needed
          document.getElementById('time').innerText = timeString;
      }

      updateTime(); // Initial call to set the time
      setInterval(updateTime, 60000); // Update the time every minute
  </script>