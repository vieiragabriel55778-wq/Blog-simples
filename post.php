<?php 
include_once("templates/header.php");

if (isset($_GET['id'])) {
    # code...
    $postid=$_GET['id'];

    $currentpost;

    foreach ($posts as $post) {
        if($post['id']== $postid){
        $currentpost=$post;

        }
    }
}

?>
<main id="poste-container">
    <div class="content-container">
        <h1 id="main-title"><?=$currentpost['title']?></h1>
        <p id="post-description"><?=$currentpost['description']?></p>
        <div class="img-container">
         <img src="<?= $base_url ?>/img/<?= $currentpost['img'] ?>" alt="<?=$currentpost['title']?>">

        </div>
        <p class="post-content">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Modi, quae iste delectus minima cum asperiores corporis! Vero odio, sunt tenetur est mollitia sequi cupiditate illum, voluptatibus deserunt, eligendi facere itaque.
        Tempora reiciendis voluptate modi cum, perferendis dolor beatae, commodi laudantium amet maxime quos quam, vel nam corporis neque quo. Optio error obcaecati nemo, ea iste non. Ad dicta praesentium magni.
        Sed sint maxime esse pariatur quos? Eum error nam voluptas molestiae, quam laboriosam. Quia cumque non sed vitae nesciunt consequuntur cum quam? Dolore sequi suscipit eos eligendi inventore necessitatibus maiores!
        Quaerat, officia? Ea odio, possimus, beatae sequi rerum dolor quae distinctio praesentium veniam velit blanditiis quia omnis. Aspernatur officiis doloribus porro necessitatibus assumenda, similique dicta laborum, quia nisi ea placeat.
        Excepturi esse dicta voluptatibus amet aperiam necessitatibus eum eligendi laudantium unde ullam, sint libero obcaecati. Illo praesentium consequatur quisquam temporibus. Quia, ducimus! Distinctio quaerat vel at quam, sit facilis fuga.</p>
    <p class="post-content">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Modi, quae iste delectus minima cum asperiores corporis! Vero odio, sunt tenetur est mollitia sequi cupiditate illum, voluptatibus deserunt, eligendi facere itaque.
        Tempora reiciendis voluptate modi cum, perferendis dolor beatae, commodi laudantium amet maxime quos quam, vel nam corporis neque quo. Optio error obcaecati nemo, ea iste non. Ad dicta praesentium magni.
        Sed sint maxime esse pariatur quos? Eum error nam voluptas molestiae, quam laboriosam. Quia cumque non sed vitae nesciunt consequuntur cum quam? Dolore sequi suscipit eos eligendi inventore necessitatibus maiores!
        Quaerat, officia? Ea odio, possimus, beatae sequi rerum dolor quae distinctio praesentium veniam velit blanditiis quia omnis. Aspernatur officiis doloribus porro necessitatibus assumenda, similique dicta laborum, quia nisi ea placeat.
        Excepturi esse dicta voluptatibus amet aperiam necessitatibus eum eligendi laudantium unde ullam, sint libero obcaecati. Illo praesentium consequatur quisquam temporibus. Quia, ducimus! Distinctio quaerat vel at quam, sit facilis fuga.</p>
    </div>
           

<aside id="nav-container">
    <h3 id="tags-title">Tags</h3>
    <ul id="tag-list">
                  <?php foreach ($currentpost['tags'] as $tag): ?>
                   <li><a href="#"><?= $tag?></a></li>
                  <?php endforeach;?> 
                  </ul>
                  <h3 id="categories-title">Categorias</h3>
                  
                  <ul id="categories-list">
                    <?php foreach ($categories as $category): ?>
                   <li><a href="#"><?= $category?></a></li>
                  <?php endforeach;?> 
                  </ul>
</aside>
</main>
<?php 
include_once("templates/footer.php");

?>