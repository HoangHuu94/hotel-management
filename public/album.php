<?php 
require_once __DIR__ . '/../config/db.php';
include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<section class="py-5 bg-white page-fade-in">
    <div class="container text-center">
        <h2 class="hotel-title-blue mb-2 text-uppercase" style="color: #004a8c; font-weight: bold; font-family: 'Playfair Display', serif; font-size: 2.8rem;">Khoảnh Khắc Royal</h2>
        <div class="decorative-divider mb-5" style="width: 150px; height: 20px; background: url('https://caolanhhotel.com/images/title-decoration.png') no-repeat center; background-size: contain; margin: 0 auto;"></div>

        <div class="d-flex justify-content-center mb-5 mt-4">
            <button id="btn-show-images" class="btn-gallery active px-4 py-2 me-2 shadow-sm fw-bold">HÌNH ẢNH</button>
            <button id="btn-show-videos" class="btn-gallery px-4 py-2 shadow-sm fw-bold">VIDEO CLIP</button>
        </div>

        <div id="image-gallery" class="row g-3">
            <?php
            $gallery_imgs = [
                'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb', // Lobby
                'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7', // Pool
                'https://images.unsplash.com/photo-1566665797739-1674de7a421a', // Room
                'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4', // Dining
                'https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2', // Spa
                'https://images.unsplash.com/photo-1564501049412-61c2a3083791'  // View
            ];
            foreach ($gallery_imgs as $img_url) {
            ?>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="album-item-container shadow-sm rounded-4 overflow-hidden">
                    <img src="<?php echo $img_url; ?>?auto=format&fit=crop&w=800&h=600&q=80" class="img-fluid w-100 hover-zoom" alt="Royal Moment">
                    <div class="album-overlay">
                        <i class="fas fa-search-plus fa-2x text-white"></i>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <div id="video-gallery" class="row g-4 d-none">
            <div class="col-md-6 mb-4">
                <div class="video-item-container shadow-sm rounded-4 overflow-hidden position-relative">
                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&h=675&q=80" class="img-fluid w-100 video-thumb">
                    <div class="video-overlay d-flex align-items-center justify-content-center">
                        <a href="#" class="play-btn"><i class="fas fa-play-circle fa-5x text-white"></i></a>
                    </div>
                    <div class="p-3 bg-light text-start border-top">
                        <h6 class="fw-bold mb-1 text-primary text-uppercase">Phim Ngắn: Một Ngày Tại Royal Resort</h6>
                        <small class="text-muted">Khám phá không gian nghỉ dưỡng đẳng cấp quốc tế.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="video-item-container shadow-sm rounded-4 overflow-hidden position-relative">
                    <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&h=675&q=80" class="img-fluid w-100 video-thumb">
                    <div class="video-overlay d-flex align-items-center justify-content-center">
                        <a href="#" class="play-btn"><i class="fas fa-play-circle fa-5x text-white"></i></a>
                    </div>
                    <div class="p-3 bg-light text-start border-top">
                        <h6 class="fw-bold mb-1 text-primary text-uppercase">Sự Kiện & Tiệc Cưới Hoàng Gia</h6>
                        <small class="text-muted">Nơi ghi dấu những khoảnh khắc hạnh phúc và thành công.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <nav aria-label="Page navigation">
              <ul class="pagination justify-content-center">
                <li class="page-item disabled"><a class="page-link rounded-circle me-2" href="#"> < </a></li>
                <li class="page-item active"><a class="page-link rounded-circle me-2" href="#" style="background-color: #004a8c; border-color: #004a8c;">1</a></li>
                <li class="page-item"><a class="page-link rounded-circle me-2" href="#">2</a></li>
                <li class="page-item"><a class="page-link rounded-circle" href="#"> > </a></li>
              </ul>
            </nav>
        </div>
    </div>
</section>

<style>
/* NÚT CHUYỂN ĐỔI */
.btn-gallery {
    border: 2px solid #004a8c; background: transparent; color: #004a8c;
    border-radius: 5px; transition: 0.3s; padding: 10px 30px;
}
.btn-gallery.active { background: #004a8c; color: #fff; }

/* ẢNH */
.album-item-container { height: 280px; position: relative; }
.album-item-container img { height: 100%; object-fit: cover; transition: 0.6s; }
.album-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 74, 140, 0.5); display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: 0.4s;
}
.album-item-container:hover .album-overlay { opacity: 1; }
.album-item-container:hover .hover-zoom { transform: scale(1.1); }

/* VIDEO THUMBNAIL 16:9 FIXED */
.video-thumb {
    height: 350px; /* Cố định chiều cao để 2 video bằng nhau */
    object-fit: cover;
}

.video-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.2); transition: 0.3s;
}
.video-item-container:hover .video-overlay { background: rgba(0,0,0,0.5); }
.play-btn { transition: transform 0.3s; }
.play-btn:hover { transform: scale(1.1); }

@media (max-width: 768px) {
    .video-thumb { height: 220px; }
    .album-item-container { height: 220px; }
}

.page-fade-in { animation: fadeIn 0.8s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const btnImg = document.getElementById('btn-show-images');
    const btnVid = document.getElementById('btn-show-videos');
    const imgGallery = document.getElementById('image-gallery');
    const vidGallery = document.getElementById('video-gallery');

    btnImg.addEventListener('click', function() {
        imgGallery.classList.remove('d-none');
        vidGallery.classList.add('d-none');
        btnImg.classList.add('active');
        btnVid.classList.remove('active');
    });

    btnVid.addEventListener('click', function() {
        vidGallery.classList.remove('d-none');
        imgGallery.classList.add('d-none');
        btnVid.classList.add('active');
        btnImg.classList.remove('active');
    });
});
</script>

<?php include '../includes/footer.php'; ?>