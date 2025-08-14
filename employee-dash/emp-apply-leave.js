// APPLY FOR LEAVE SECTION
function openConfirmationModal() {
  document.getElementById('confirmationModal').style.display = 'block';
}

function closeConfirmationModal() {
  document.getElementById('confirmationModal').style.display = 'none';
}

function submitLeaveForm() {
  closeConfirmationModal();

  var employeeID = document.getElementById("employeeID").value;
  var fullName = document.getElementById("fullName").value;
  var startDate = document.getElementById("startDate").value;
  var endDate = document.getElementById("endDate").value;
  var leaveType = document.getElementById("leaveType").value;
  var reason = document.getElementById("reason").value;

  if (!employeeID || !fullName || !startDate || !endDate || !leaveType || !reason) {
      alert("Please fill out the form completely.");
      return;
  }

  // AJAX request to send data to the server
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'emp-apply-leave-section.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.onreadystatechange = function () {
      if (xhr.readyState === 4 && xhr.status === 200) {
          var submissionDateTime = new Date().toLocaleString();
          alert("Leave application submitted! Kindly wait for the approval.\nSubmitted on: " + submissionDateTime);
          document.getElementById("leaveForm").reset();
      }
  };
  xhr.send(
      'employeeID=' + encodeURIComponent(employeeID) +
      '&fullName=' + encodeURIComponent(fullName) +
      '&startDate=' + encodeURIComponent(startDate) +
      '&endDate=' + encodeURIComponent(endDate) +
      '&leaveType=' + encodeURIComponent(leaveType) +
      '&reason=' + encodeURIComponent(reason)
  );
}