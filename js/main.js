function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('show');
  document.querySelector('.sidebar-backdrop').classList.toggle('show');
}
function toggleUserMenu(){
  document.getElementById('userMenu').classList.toggle('show');
}
function toggleCategories(){
  document.getElementById('categoriesMenu').classList.toggle('show');
}
function scrollCarousel(dir,id){
  var track=document.getElementById(id).querySelector('.carousel-track');
  track.scrollBy({ left: dir==='next'?track.clientWidth*0.8:-track.clientWidth*0.8, behavior: 'smooth' });
}