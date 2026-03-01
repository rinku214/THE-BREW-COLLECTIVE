<footer class="footer">
    <div class="footer__inner">
        <div class="footer__contents">

            <div class="footer__site-content">

                <div class="footer__site-content-logo">
                    THE BREW<br> COLLECTIVE
                </div>

                <div class="footer__site-content-text">
                    時が紡ぐ至高の一杯。2018年の創業以来、昼夜を問わず最高のコーヒー体験をお届けしています。
                </div>

                <div class="footer__site-content-SNSs">
                    <a href="https://instagram.com" class="footer__site-content-sns"><img src="<?php echo get_template_directory_uri() ?>/img/instagram-icon.svg" alt="インスタグラムアイコン"></a>
                    <a href="https://facebook.com" class="footer__site-content-sns"><img src="<?php echo get_template_directory_uri() ?>/img/facebook-icon.svg" alt="フェイスブックアイコン"></a>
                    <a href="https://x.com" class="footer__site-content-sns"><img src="<?php echo get_template_directory_uri() ?>/img/twitter-icon.svg" alt="ツイッターアイコン"></a>
                </div>

            </div>

            <nav class="footer__site-nav">
                <div class="footer__site-nav-title">ナビゲーション</div>
                <ul class="footer__site-nav-lists">
                    <li class="footer__site-nav-list"><a href="<?php echo home_url('menu'); ?>">メニュー</a></li>
                    <li class="footer__site-nav-list"><a href="<?php echo home_url('gift'); ?>">ギフト</a></li>
                    <li class="footer__site-nav-list"><a href="<?php echo home_url('store-information'); ?>">店舗情報</a></li>
                    <li class="footer__site-nav-list"><a href="<?php echo home_url('order'); ?>">オンライン注文</a></li>
                </ul>
            </nav>

            <div class="footer__site-details">
                <div class="footer__site-details-title">営業時間・お問い合わせ</div>

                <div class="footer__site-details-days">
                    <div class="footer__site-details-day">月曜日 - 日曜日</div>
                    <div class="footer__site-details-time">6:30-22:00</div>
                </div>
                <div class="footer__site-details-last-order">ラストオーダー 21:30</div>

                <div class="footer__site-details-list">
                    <img src="<?php echo get_template_directory_uri() ?>/img/pin-icon.svg" alt="ピンアイコン">
                    東京都渋谷区神宮前 1-23-45
                </div>
                <div class="footer__site-details-list">
                    <img src="<?php echo get_template_directory_uri() ?>/img/phone-icon.svg" alt="電話アイコン">
                    03-1234-5678
                </div>
                <div class="footer__site-details-list">
                    <img src="<?php echo get_template_directory_uri() ?>/img/email-icon.svg" alt="メールアイコン">
                    hello@thebrewcollective.jp
                </div>
            </div>


        </div>

        <div class="copyright">
            <div class="copyright__text">© 2026 THE BREW COLLECTIVE. All rights reserved. | 20XX年創業</div>
            <div class="copyright__texts">
                <div class="copyright__policy">プライバシーポリシー</div>
                <div class="copyright__tos">利用規約</div>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>