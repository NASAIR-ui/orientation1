const menuModal = document.getElementById('menuModal');
const menuBtn = document.getElementById('openMenu');
const closeMenu = document.getElementById('closeMenu');

menuBtn.onclick = () => { menuModal.style.display = 'flex'; }
closeMenu.onclick = () => { menuModal.style.display = 'none'; }
window.onclick = (e) => { if(e.target == menuModal) menuModal.style.display = 'none'; }

const adminModal = document.getElementById('adminModal');
const adminBtn = document.getElementById('openAdmin');
const closeAdmin = document.getElementById('closeAdmin');

adminBtn.onclick = () => { adminModal.style.display = 'flex'; }
closeAdmin.onclick = () => { adminModal.style.display = 'none'; }
window.onclick = (e) => { if(e.target == adminModal) adminModal.style.display = 'none'; }
