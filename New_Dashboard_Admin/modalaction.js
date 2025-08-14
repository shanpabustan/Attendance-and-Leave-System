const myModal = document.getElementById('mymodal')
const myInput = document.getElementById('action')

myModal.addEventListener('shown.bs.modal', () => {
  myInput.focus()
})