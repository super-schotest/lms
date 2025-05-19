
<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://rawgit.com/LeshikJanz/libraries/master/Bootstrap/baguetteBox.min.css">
<style>

.container.gallery-container {
background-color: #fff;
color: #35373a;
padding: 30px 0px;
}
.gallery-container h1 {
text-align: center;
margin-top: 50px;
font-family: 'Droid Sans', sans-serif;
font-weight: bold;
}
.gallery-container p.page-description {
text-align: center;
margin: 25px auto;
font-size: 18px;
color: #999;
}
.tz-gallery {
padding: 40px;
}
/* Override bootstrap column paddings */
.tz-gallery .row > div {
padding: 2px;
}
.tz-gallery .lightbox img {
width: 100%;
border-radius: 0;
position: relative;
}
.tz-gallery .lightbox:before {
position: absolute;
top: 50%;
left: 50%;
margin-top: -13px;
margin-left: -13px;
opacity: 0;
color: #fff;
font-size: 26px;
font-family: 'Glyphicons Halflings';
content: '\e003';
pointer-events: none;
z-index: 9000;
transition: 0.4s;
}
.tz-gallery .lightbox:after {
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 100%;
opacity: 0;
background-color: rgba(46, 132, 206, 0.7);
content: '';
transition: 0.4s;
}
.tz-gallery .lightbox:hover:after, .tz-gallery .lightbox:hover:before {
opacity: 1;
}
.baguetteBox-button {
background-color: transparent !important;
}

@media(max-width: 768px) {
body {
padding: 0;
}
}
</style>
<main id="gallery-page">
  <div class="container gallery-container">
  <h1><?php echo $category_detail['title']; ?></h1>
  <div class="tz-gallery">
  <div class="row">
    <?php
      if (!empty($gallery_data)) {
foreach ($gallery_data as $rows) { ?>
  <div class="col-sm-6 col-md-4"> <a class="lightbox" href="<?php echo SCHOTEST . ('assets/uploads/institutes/gallery/') . $rows['img'] ?>"> <img style="height: 270px;" src="<?php echo SCHOTEST . ('assets/uploads/institutes/gallery/') . $rows['img'] ?>" alt="Coast"> </a> </div>

<?php }
} else {
?>
<h2 class="text-center mt-5 pt-4 mb-1">Image gallery not available.</h2>
<?php } ?>
  </div>
  </div>
  </div>

  </main>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.8.1/baguetteBox.min.js"></script>
  <script>
  baguetteBox.run('.tz-gallery');
  </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
