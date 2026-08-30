<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/destyle.css@1.0.15/destyle.min.css"
    />
    <link rel="stylesheet" href="<?php php echo get_template_directory_uri(); ?>/assets/css/style.css" />
    
  </head>

  <body>
    <header>
      <h1>
        <a href=""><img src="images/tama-cafe4.png" alt="" /></a>
      </h1>

      <nav>
        <ul>
           <li><a href="index.html">ホーム</a></li>
          <li><a href="menu.html">メニュー</a></li>
          <li><a href="#access">アクセス</a></li>
          <li><a href="">お問い合わせ</a></li>
          <li><a href="news.html">新着情報</a></li>
        </ul>
      </nav>
    </header>

    <main>
        <!-- メインビジュアル -->
      <div class="mainvisual">
        <img src="images/27168028_m.jpg" alt="" />
      </div>

       <!-- コンセプト -->
      <section class="concept-section">
        <div class="concept-content">
          <div class="concept-text">
            <h2>CONCEPT</h2>
            <p class="concept-subtitle">自然とコーヒーが織りなす癒しの空間</p>
            <p class="concept-description">
            忙しい日々の中で、<br />ふと立ち止まり、深呼吸できる場所をつくりたいと <br>2022年にオープンしました。
          </p>
            <p class="concept-description">
            多摩の自然に囲まれたこの場所で、<br />時間に追われることなく、ゆったりとしたひとときをお過ごしください。
          </p>
            </p>
           
          </div>
          <div class="concept-image">
            <img src="images/cake_m.jpg" alt="コーヒーとケーキ" />
          </div>
        </div>
        <div class="concept-highlight"></div>
      </section>



  <!-- NEWS セクション -->
      <section class="text-section">
  <div class="post_area">
    <div class="inner">

    
      <section class="news_cont">
        <h2 class="in_title"><span>NEWS</span></h2>
        <ul>
          <li>
            <a href="#">
              <time>2025/06/02</time>
              <h3>バリスタが教えるドリップコーヒーの美味しい淹れ方セミナー開催のお知らせ</h3>
            </a>
          </li>
          <li>
            <a href="#">
              <time>2025/4/24</time>
              <h3>ゴールデンウィーク営業日のお知らせ</h3>
            </a>
          </li>
          <li>
            <a href="#">
              <time>2024/12/30</time>
              <h3>年末年始営業時間のお知らせ</h3>
            </a>
          </li>
        </ul>
        <a class="more" href="#">MORE</a>
      </section>

      <!-- BLOG セクション -->
      <section class="term_cont">
        <h2 class="in_title"><span>BLOG</span></h2>
        <ul>
          <li>
            <a href="#">
              <div class="img_box">
                <img src="images/captino.png" alt="ブログ画像1">
              </div>
              <div class="entry_box">
                <time>2025/05/30</time>
                <h3>カフェで迷わない！ラテ・カプチーノ・フラットホワイトの違いとは？</h3>
              </div>
            </a>
          </li>
          <li>
            <a href="#">
              <div class="img_box">
                <img src="images/morning-coffee_640.jpg" alt="ブログ画像2">
              </div>
              <div class="entry_box">
                <time>2025/05/28</time>
                <h3>朝におすすめ！頭がすっきり冴えるモーニングコーヒーの選び方</h3>
              </div>
            </a>
          </li>
          <li>
            <a href="#">
              <div class="img_box">
                <img src="images/specialcoffee_640.jpg" alt="ブログ画像3">
              </div>
              <div class="entry_box">
                <time>2025/05/27</time>
                <h3>スペシャルティコーヒーって何？「おいしさの違い」を徹底解説</h3>
              </div>
            </a>
          </li>
        </ul>
        <a class="more" href="#">MORE</a>
      </section>
    </div>
  </div>
</section>

<!-- アクセス -->
 <section id="access" class="access">
     <div class="content">
            <h2>access</h2>
     
            <div class="imgBox flexB">
                <dl>
                                <dt>アクセス</dt>
                    <dd>〒206-0013 東京都多摩市桜ケ丘３丁目 <br>
     駐車場有：専用駐車場６台分 </dd>
                                            <dt>電話番号</dt>
                    <dd><a href="tel:0420001111">042-000-1111</a></dd>
                                            <dt>営業時間</dt>
                    <dd>平日 7:00～22:00／ 土曜 7:30～22:00／ 日・祝日 8:00～22:00</dd>
                    <dt>定休日</dt>
                    <dd>不定休</dd>
                            </dl>
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d405.30862556262565!2d139.44400568789212!3d35.640814800000015!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6018e3999bf367d1%3A0xaf736513872136ec!2z5qGc44O25LiY44Ot44O844K_44Oq44O8!5e0!3m2!1sja!2sjp!4v1748801303133!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
 </section>
    </main>




    
  
 <footer>
      <p class="copyright is-center mt-2l">
        © 2025- Tama-cafe Co., Ltd. All right reserved.
      </p>
    </footer>
  </body>
</html>
