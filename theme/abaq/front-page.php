<?php
get_header();
$products = function_exists( 'abaq_products' ) ? abaq_products() : array();
$families = get_terms( array( 'taxonomy' => 'abaq_family', 'hide_empty' => true ) );
$img      = function ( $file ) {
	return esc_url( get_theme_file_uri( 'assets/img/' . $file ) );
};
?>
  <section class="hero" id="hero">
    <div class="wrap hero-grid">
      <div class="hero-copy">
        <h1 data-reveal><?php echo esc_html( abaq_text( 'hero_title' ) ); ?></h1>
        <p data-reveal><?php echo esc_html( abaq_text( 'hero_intro' ) ); ?></p>
        <div class="cta" data-reveal>
          <a class="btn accent" href="#shop">تسوّقي العطور</a>
          <a class="btn ghost light" href="#guide">ساعديني أختار</a>
        </div>
        <ul class="facts" data-reveal>
          <li>علبة هدية مجانًا</li>
          <li>شحن مجاني فوق <?php echo esc_html( abaq_money( abaq_text( 'free_ship' ) ) ); ?></li>
          <li>استبدال خلال 7 أيام</li>
        </ul>
      </div>
      <div class="scene hero-scene" aria-hidden="true">
        <canvas data-scene="bottle" data-colors="#FFF4E6,#2B1E22,#D98897,#F3C6A5"></canvas>
        <svg class="scene-fallback" viewBox="0 0 120 170" role="img" aria-label="زجاجة عطر">
          <defs>
            <linearGradient id="fl" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#D98897"/><stop offset="1" stop-color="#F3C6A5"/></linearGradient>
            <linearGradient id="fb" x1="0" x2="1"><stop offset="0" stop-color="#8A6226"/><stop offset=".4" stop-color="#E4C58A"/><stop offset="1" stop-color="#8A6226"/></linearGradient>
          </defs>
          <ellipse cx="60" cy="162" rx="40" ry="4.5" fill="#000" opacity=".25"/>
          <rect x="42" y="12" width="36" height="30" rx="5" fill="url(#fb)"/><rect x="52" y="40" width="16" height="14" fill="url(#fl)"/>
          <rect x="18" y="52" width="84" height="106" rx="14" fill="url(#fl)"/><rect x="34" y="82" width="52" height="52" rx="3" fill="#FFF7EA" opacity=".92"/>
        </svg>
      </div>
    </div>
  </section>

  <section class="banner" aria-label="المجموعة">
    <figure data-reveal>
      <img src="<?php echo $img( 'collection.jpg' ); ?>" alt="ثلاث زجاجات عطر بسيطة على حجر رملي أمام جدار أخضر مزرق (صورة مولّدة بالذكاء الاصطناعي)" width="1600" height="900" loading="lazy">
      <figcaption>تراكيب من الورد والعود والعنبر والحمضيات، في زجاجات بسيطة لا تنافس الرائحة.</figcaption>
    </figure>
  </section>

  <section class="section shop" id="shop">
    <div class="wrap">
      <div class="shop-head">
        <h2 data-reveal>اختاري عائلتكِ</h2>
        <div class="chips" role="group" aria-label="عائلة الرائحة" data-reveal>
          <button type="button" class="chip" aria-pressed="true" data-fam="all">الكل</button>
          <?php foreach ( $families as $f ) : ?>
            <button type="button" class="chip" aria-pressed="false" data-fam="<?php echo esc_attr( $f->name ); ?>"><?php echo esc_html( $f->name ); ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="count-line" id="shown" aria-live="polite"></p>
      <ul class="grid" id="grid">
        <?php foreach ( $products as $i => $p ) { get_template_part( 'parts/card', null, array( 'p' => $p, 'i' => $i ) ); } ?>
      </ul>
      <?php if ( ! $products ) : ?><p>لم تُضف عطور بعد. أضيفيها من لوحة التحكم ← العطور.</p><?php endif; ?>
    </div>
  </section>

  <section class="section story" id="story">
    <div class="wrap story-grid">
      <figure data-reveal><img src="<?php echo $img( 'story.jpg' ); ?>" alt="زجاجة عطر بغطاء ذهبي وردي أمام خلفية خضراء مزرقة مع بتلات ورد (صورة مولّدة بالذكاء الاصطناعي)" width="895" height="1120" loading="lazy"></figure>
      <div>
        <h2 data-reveal>عطرٌ يشبه يومكِ</h2>
        <p data-reveal>بدأنا بسؤال بسيط: لماذا يصعب اختيار العطر من وصفٍ مكتوب؟ لذلك نكتب لكل عطر ثلاث طبقات بلغة واضحة، ونرسل عيّنة من عطرٍ آخر مع كل طلب، لتجربيه قبل أن تقرري.</p>
        <p data-reveal>لا نبالغ في الوعود: ما تقرئينه هنا هو ما يصلكِ.</p>
      </div>
    </div>
  </section>

  <section class="section guide" id="guide">
    <div class="wrap guide-grid">
      <div>
        <h2 data-reveal>ثلاثة أسئلة، وعطر يناسبكِ</h2>
        <p data-reveal>لا تحتاجين إلى معرفة أسماء المكوّنات. أجيبي بما تحبين، ونقترح عليكِ عطرين.</p>
      </div>
      <form class="quiz" id="quiz" data-reveal>
        <fieldset><legend>متى ستضعينه غالبًا؟</legend>
          <label><input type="radio" name="occ" value="يومي" checked><span>كل يوم</span></label>
          <label><input type="radio" name="occ" value="مناسبة"><span>في المناسبات</span></label>
          <label><input type="radio" name="occ" value="سهرة"><span>في السهرات</span></label>
        </fieldset>
        <fieldset><legend>أي إحساس تفضلين؟</legend>
          <label><input type="radio" name="mood" value="منعش" checked><span>منعش وخفيف</span></label>
          <label><input type="radio" name="mood" value="ناعم"><span>ناعم وزهري</span></label>
          <label><input type="radio" name="mood" value="دافئ"><span>دافئ وعميق</span></label>
        </fieldset>
        <fieldset><legend>كم تريدينه أن يبقى؟</legend>
          <label><input type="radio" name="pow" value="خفيف" checked><span>أثرٌ خفيف</span></label>
          <label><input type="radio" name="pow" value="وسط"><span>متوسط</span></label>
          <label><input type="radio" name="pow" value="قوي"><span>يلفت الانتباه</span></label>
        </fieldset>
        <button class="btn" type="submit">اقترحي لي</button>
        <div class="result" id="result" aria-live="polite"></div>
      </form>
    </div>
  </section>

  <section class="section info" id="info">
    <div class="wrap">
      <h2 data-reveal>الشحن والاستبدال</h2>
      <div class="info-grid">
        <div data-reveal><h3>الشحن</h3><p>من 2 إلى 4 أيام عمل داخل المملكة. الشحن مجاني للطلبات فوق <?php echo esc_html( abaq_money( abaq_text( 'free_ship' ) ) ); ?>، وما دونها 25 ر.س.</p></div>
        <div data-reveal><h3>التغليف</h3><p>كل طلب في علبة هدية، وتستطيعين إضافة بطاقة بخط يدنا باسم من تهدينه.</p></div>
        <div data-reveal><h3>الاستبدال</h3><p>خلال 7 أيام إن لم يُفتح العطر. وإن وصلكِ تالفًا نبدّله دون تكلفة.</p></div>
      </div>
    </div>
  </section>
<?php get_footer();
