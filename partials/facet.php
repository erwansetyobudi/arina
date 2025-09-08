<div class="s-main-content container">
    <div class="row">
        <!-- Main Facet in Left Column Start -->
        <div class="col-lg-9 col-sm-9 col-xs-12">
            <h2 class="facet-title-heading">Koleksi</h2>
                    <div class="col-sm-12 note">
                      <p>Saat ini terdapat <a href="/Search/Results">5,295,664</a> entri di dalam Indonesia OneSearch. Koleksi ini dikumpulkan dengan metode harvesting otomatis dari repositori milik <a href="/Search/Partners">organisasi mitra</a>, yang berasal dari berbagai sektor.</p>

                      <p>Melalui IOS, anda juga bisa mengakses <a href="/Summon/Home">e-resource internasional</a> yang kami langgan. Jika anda belum memiliki akun e-resources, silahkan mendaftar secara gratis <a href="http://e-resources.perpusnas.go.id">di sini</a>.</p>
                    </div>
            <p class="vertical-space"> </p>
             <h2 class="facet-title-heading">Mitra</h2>

        <div class="row features"> 
          <div class="col-sm-4 feature-col">
            <i class="fa fa-building"></i><br>
            <a href="/Repositories/Institution?status=ok">Institusi (971)</a>
          </div>
          <div class="col-sm-4 feature-col">
            <i class="fa fa-university"></i><br>
            <a href="/Repositories/Library?status=ok">Perpustakaan (1181)</a>
          </div>
          <div class="col-sm-4 feature-col">
            <i class="fa fa-database"></i><br>
            <a href="/Repositories/Repository?status=ok">Repositori (5044)</a>
          </div>
        </div>

   <p class="vertical-space"> </p>
   <h2 class="facet-title-heading">IOS Links</h2>

        <div class="row features"> 
          <div class="col-sm-4 feature-col">
            <i class="fa fa-share-alt"></i><br>
            <a href="http://explorer.onesearch.id" target="_blank">IOS Explorer</a>
          </div>
          <div class="col-sm-4 feature-col">
            <i class="fa fa-random"></i><br>
            <a href="http://citation.onesearch.id" target="_blank">IOS CiteMiner</a>
          </div>
          <div class="col-sm-4 feature-col">
            <i class="fa fa-bar-chart"></i><br>
            <a href="http://analytics.onesearch.id" target="_blank">IOS Analytics</a>
          </div>
        </div>


         <p class="vertical-space"> </p>
         <h2 class="facet-title-heading">Fitur-fitur</h2>

        <div class="features">
          <div class="row"> 
            <div class="col-sm-2 feature-col" data-toggle="tooltip" data-placement="top" title="" data-original-title="All repositories and formats in one search interface.">
              <i class="fa fa-search"></i><br>Satu Interface Pencarian            </div>
            <div class="col-sm-2 feature-col" data-toggle="tooltip" data-placement="top" title="" data-original-title="Records of the same title will be displayed as one record.">
              <i class="fa fa-object-group"></i><br>Anti Duplikat            </div>
            <div class="col-sm-2 feature-col">
              <i class="fa fa-list"></i><br>Pencarian Samping            </div>
            <div class="col-sm-2 feature-col">
              <i class="fa fa-cogs"></i><br>Analisa Teks            </div>
            <div class="col-sm-2 feature-col">
              <i class="fa fa-clone"></i><br>Jendela Pencarian Lokal            </div>
            <div class="col-sm-2 feature-col">
              <i class="fa fa-tablet"></i><br>Integrasi iPusnas            </div>
          </div>

          <div class="row features"> 
            <div class="col-sm-2 feature-col col-sm-offset-4">
              <i class="fa fa-file-text"></i><br>Pencarian Fullteks            </div>
            <div class="col-sm-2 feature-col">
              <i class="fa fa-puzzle-piece"></i><br>Jejaring Pengetahuan            </div>
          </div>
        </div>
        <p class="vertical-space"> </p>
        


            <h2 class="facet-title-heading">Browse Collection Type</h2>
                <div class="facet-mainpage">
                    <?php
                    // query librarian data

                    $coll_q = $dbs->query('
                    SELECT mc.coll_type_name, COUNT(b.biblio_id) AS hasil FROM mst_coll_type AS mc
                    LEFT JOIN item AS i ON mc.coll_type_id= i.coll_type_id
                    LEFT JOIN biblio AS b ON i.biblio_id= b.biblio_id
                    GROUP BY mc.coll_type_name');
                    if ($coll_q->num_rows > 0) {
                      while ($colltype = $coll_q->fetch_assoc()) {
                        $aut = $colltype['coll_type_name'];
                        $r_aut = str_replace(',',' ',$aut);
                        
                        $value = 3;
                        $last_name = implode(" ", array_slice(explode(" ", $r_aut),0,$value));
                    echo '<div class="col-lg-2 col-md-2 facet-item">';
                    echo '<h1 class="facet-count"><a href="index.php?colltype='.$last_name.'&search=search">'.$colltype['hasil'].'</a></h1>';
                    echo '<p class="facet-text"><a href="index.php?colltype='.$last_name.'&search=search">'.$last_name.'</a></p>';
                    echo '</div>';
                     }
                    } else {
                      echo '<p>No Librarian data yet</p>';
                      echo '</div>';
                    }
                    ?>
                </div>
            <p class="vertical-space"> </p>
            <h2 class="facet-title-heading">Browse Subjects</h2>
                <div class="facet-mainpage">
                  <?php
                      // query librarian data
                      $topi_q = $dbs->query('
                      SELECT mt.topic, COUNT(b.biblio_id) AS hasil FROM mst_topic AS mt
                      LEFT JOIN biblio_topic AS bt ON mt.topic_id= bt.topic_id
                      LEFT JOIN biblio AS b ON bt.biblio_id= b.biblio_id
                      GROUP BY mt.topic_id');
                      if ($topi_q->num_rows > 0) {
                        while ($topic = $topi_q->fetch_assoc()) {
                          $aut = $topic['topic'];
                          $r_aut = str_replace(',',' ',$aut);
                          
                          $value = 3;
                          $last_name = implode(" ", array_slice(explode(" ", $r_aut),0,$value));
                          echo '<div class="col-lg-2 col-md-2 facet-item">';
                          echo '<h1 class="facet-count"><a href="index.php?topic='.$last_name.'&search=search">'.$topic['hasil'].'</a></h1>';
                          echo '<p class="facet-text"><a href="index.php?topic='.$last_name.'&search=search">'.$last_name.'</a></p>';
                          echo '</div>';
                     }
                    } else {
                      echo '<p>No Librarian data yet</p>';
                      echo '</div>';
                    }
                    ?>
                </div>
          <p class="vertical-space"> </p>
        </div>
        <!-- Main Facet in Left Column END -->


        <!-- Right Column Start -->
        <div class="col-lg-3 col-sm-3 col-xs-12">
            <div class="col-lg-12 col-sm-12 col-xs-12">
                <h3 class="facet-title-heading-sector"><?php echo __('Library News'); ?></h3>
                    <div class="facet-sidebar">
                          <?php
                             $current_news = "SELECT content_id, content_title, content_desc,
                                      content_path, is_news, last_update 
                                      FROM content WHERE is_news IS NOT NULL 
                                      ORDER BY input_date DESC LIMIT 0,15";
                              $current_news_q = $dbs->query($current_news);
                              while ($current_news_d = $current_news_q->fetch_assoc()) {
                              if (is_null($current_news_d['content_desc'])) {
                                  $notes = '<i style="color:#f00;">Tidak ada deskripsi</i>';
                                } else {
                                  $notes = substr($current_news_d['content_desc'],0, 300).'... (<a href="?p='.$current_news_d['content_path'].'">Baca Selengkapnya</a>)';
                              }
                              $html_str  = '<ul class="facet-list">';
                               
                              $html_str .= '<li class="facet-list-text"><strong><a href="?p='.$current_news_d['content_path'].'"><i class="fa fa-caret-right"></i> '.$current_news_d['content_title'].'</a></strong></li>';
                              $html_str .= '</li>';
                              $html_str .= '</ul>';
                              echo $html_str;
                              }                              
                          ?>
                    </div>
            </div>
        <p class="vertical-space">&nbsp;</p>
      </div>
      <!-- Right Column END -->
    </div>
</div>
</div>

