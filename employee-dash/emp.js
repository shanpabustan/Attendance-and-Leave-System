// FOR HOVERED CLASS TO SELECTED ITEMS
let list = document.querySelectorAll(".navigation li");

function activeLink(){
    list.forEach((item => {
        item.classList.remove("hovered");
    }));
    this.classList.add("hovered");
}
list.forEach((item) => item.addEventListener("mouseover", activeLink));


// REAL-TIME DATE AND TIME
function updateDateTime() {
    var now = new Date();
    var dateTimeString = now.toLocaleString();
    document.getElementById('datetime').innerText = dateTimeString;
}
setInterval(updateDateTime, 1000); // Update every second


// MENU TOGGLE
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function (){
navigation.classList.toggle("active");
main.classList.toggle("active");
};


// ATTENDANCE SECTION
var timeInSubmitted = false;
var timeOutSubmitted = false;
var timeInInfo = {};

function showModal(action) {
    var modal = document.getElementById('timeModal');
    var title = document.getElementById('modalTitle');
    var dateTimeInput = document.getElementById('dateTime');
    var currentDate = new Date();
    var dateString = currentDate.toLocaleDateString() + ' ' + currentDate.toLocaleTimeString();

    if (action === 'Time In' && !timeInSubmitted) {
        title.innerText = 'Time In';
        dateTimeInput.value = dateString;
        modal.style.display = 'block';
    } else if (action === 'Time Out' && timeInSubmitted && !timeOutSubmitted) {
        title.innerText = 'Time Out';
        dateTimeInput.value = dateString;
        modal.style.display = 'block';
    } else {
        if (action === 'Time Out' && !timeInSubmitted) {
            alert('You cannot Time Out without first Timing In.');
        } else {
            alert('You have already submitted your ' + action.toLowerCase() + ' for today.');
        }
    }
}

function closeModal() {
    document.getElementById('timeModal').style.display = 'none';
}

function submitForm() {
    var employeeID = document.getElementById('employeeID').value;
    var fullName = document.getElementById('fullName').value;
    var action = document.getElementById('modalTitle').innerText;
    var dateTime = document.getElementById('dateTime').value;

    // Format date and time for MySQL insertion
    var currentDate = new Date();
    var dateTime = currentDate.toISOString().slice(0, 19).replace('T', ' ');

    // Determine the table based on the action
    var tableName = (action === 'Time In') ? 'timein' : 'timeout';


    if (action === 'Time In') {
        timeInInfo = { employeeID, fullName };
        timeInSubmitted = true;
        document.getElementById('timeInBtn').classList.add('time-submitted');
    } else if (action === 'Time Out') {
        if (employeeID !== timeInInfo.employeeID || fullName !== timeInInfo.fullName) {
            alert('Employee ID or Full Name does not match the Time In information.');
            return;
        }
        timeOutSubmitted = true;
        document.getElementById('timeOutBtn').classList.add('time-submitted');
    }

   // AJAX request to send data to the server
   var xhr = new XMLHttpRequest();
   xhr.open('POST', 'emp-attendance-section.php', true);
   xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
   xhr.onreadystatechange = function() {
       if (xhr.readyState === 4 && xhr.status === 200) {
           alert(action + ' recorded:\nEmployee ID: ' + employeeID + '\nFull Name: ' + fullName + '\nDate and Time: ' + dateTime);
           closeModal();
       }
   };
   xhr.send('employeeID=' + encodeURIComponent(employeeID) + '&fullName=' + encodeURIComponent(fullName) + '&action=' + encodeURIComponent(action) + '&dateTime=' + encodeURIComponent(dateTime));
}

        // LOGOUT SECTION
        function openLogoutConfirmationModal() {
            document.getElementById('logoutConfirmationModal').style.display = 'block';
        }

        function closeLogoutConfirmationModal() {
            document.getElementById('logoutConfirmationModal').style.display = 'none';
        }

        function logout() {
            // Perform any logout-related actions here
            // For example, redirecting to the logout page or clearing session data

            // Close the confirmation modal
            closeLogoutConfirmationModal();
        }