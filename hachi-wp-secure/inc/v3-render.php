<?php
/**
 * HACHI Corporate Site render helpers.
 *
 * @package HACHI
 */

defined( 'ABSPATH' ) || exit;

function hachi_cd_arrow(): string {
    return '<span aria-hidden="true">&rarr;</span>';
}

function hachi_cd_eyebrow( string $label ): void {
    ?>
    <div class="cd-eyebrow"><span></span><p><?php echo esc_html( $label ); ?></p></div>
    <?php
}

function hachi_cd_more( string $url, string $label ): void {
    printf(
        '<a class="cd-more" href="%s">%s %s</a>',
        esc_url( $url ),
        esc_html( $label ),
        hachi_cd_arrow()
    );
}

function hachi_cd_contact_dark(): void {
    ?>
    <section class="cd-section cd-contact-dark" id="contact">
        <div class="cd-container">
            <?php hachi_cd_eyebrow( 'Contact' ); ?>
            <div class="cd-deco">CONTACT</div>
            <h2>お問い合わせ</h2>
            <p>製品開発、事業開発、専門顧問、コンディション・インサイトに関するご相談を承ります。</p>
            <div class="cd-btn-group">
                <a class="cd-btn cd-btn--light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム <?php echo hachi_cd_arrow(); ?></a>
                <a class="cd-btn cd-btn--ghost" href="<?php echo esc_url( home_url( '/service/' ) ); ?>">事業を見る <?php echo hachi_cd_arrow(); ?></a>
            </div>
        </div>
    </section>
    <?php
}

function hachi_cd_footer_note(): string {
    return 'コンディション・インサイトは医療行為ではありません。健康状態に不安がある場合は医療機関へご相談ください。';
}

function hachi_cd_note_url_for_post( int $post_id ): string {
    $url = trim( (string) get_post_meta( $post_id, '_hachi_note_url', true ) );
    if ( $url === '' || ! wp_http_validate_url( $url ) ) {
        return '';
    }
    $host = wp_parse_url( $url, PHP_URL_HOST );
    if ( ! is_string( $host ) || ! preg_match( '/(^|\.)note\.com$/i', $host ) ) {
        return '';
    }
    return esc_url_raw( $url );
}

function hachi_cd_news_items( int $limit = 30 ): array {
    if ( function_exists( 'hachi_get_classified_items' ) ) {
        return hachi_get_classified_items( [ 'category' => 'all', 'limit' => $limit ] );
    }
    return [];
}

function hachi_v3_render_home(): void {
    ?>
    <main id="main-content" class="cd-page cd-home cd-brand">
        <section class="cd-hero cd-brand-hero">
            <div class="cd-container cd-brand-hero-inner">
                <div class="cd-brand-kicker">HACHI Inc. / Human Knowledge &amp; Development</div>
                <h1>身体を知ることから、<br>まだない価値をつくる。</h1>
                <p class="cd-brand-lead">人の身体には、まだ十分に理解されていないことがある。<br>身体の専門知を、製品やサービス、社会の仕組みへ。</p>
                <div class="cd-btn-group">
                    <a class="cd-btn cd-btn--light" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">私たちの思想</a>
                    <a class="cd-btn cd-btn--ghost" href="<?php echo esc_url( home_url( '/service/#development' ) ); ?>">企業との取り組み</a>
                </div>
            </div>
        </section>

        <section class="cd-section cd-brand-statement">
            <div class="cd-container cd-brand-split">
                <div><p class="cd-brand-label">PHILOSOPHY</p><h2>身体の暗黙知を、<br>再現可能な判断知へ。</h2></div>
                <div class="cd-copy">
                    <p>同じような不調を抱えていても、その背景は一人ひとり違う。現場で身体と向き合うほど、知識を持つことと、目の前の人に適切な判断を下すことの間には、大きな隔たりがあると感じてきました。</p>
                    <p>HACHIは、現場で積み重ねた観察と判断を、検証し、引き継げる知識へと変えていきます。身体への理解を深めることを、新しい価値を生み出す出発点にしています。</p>
                    <?php hachi_cd_more( home_url( '/about/' ), 'HACHIの考え方' ); ?>
                </div>
            </div>
        </section>

        <section class="cd-section cd-brand-business">
            <div class="cd-container">
                <p class="cd-brand-label">BUSINESS &amp; RESEARCH</p>
                <h2>身体の専門性を、<br>事業の力に。</h2>
                <p class="cd-copy">身体に関わる製品やサービスの開発に、現場の専門知識を組み込みます。研究開発の段階から、利用する人の視点で価値を考え、実証を重ねます。</p>
                <div class="cd-brand-grid">
                    <article><h3>製品・事業開発</h3><p>身体に関する課題設定、製品の仕様検討、現場での検証設計を通じ、新しい事業や製品の開発をご支援します。</p></article>
                    <article><h3>身体知の研究・技術開発</h3><p>専門家が何を観察し、どう判断するのか。判断の過程を整理し、AIやデジタル技術で扱える形にする研究開発に取り組んでいます。</p></article>
                    <article><h3>現場実践</h3><p>企業や個人のコンディショニング支援を通じ、身体の変化を観察し、実践から新たな知見を蓄積します。</p></article>
                </div>
                <?php hachi_cd_more( home_url( '/service/' ), '事業と取り組み' ); ?>
            </div>
        </section>

        <section class="cd-section">
            <div class="cd-container cd-brand-split">
                <div><p class="cd-brand-label">FOUNDER</p><h2>現場から、<br>考え続ける。</h2></div>
                <div class="cd-copy">
                    <p>代表の佐々木は、アスレティックトレーナーとして14年間、身体評価と運動指導に携わってきました。専門職教育、ジム経営、法人へのコンディショニング支援を通じて、一人の専門家の経験を、より多くの人に届く仕組みに変えることを目指しています。</p>
                    <p class="cd-brand-signature">株式会社HACHI 代表取締役　佐々木 譲崇</p>
                    <?php hachi_cd_more( home_url( '/about/#founder' ), '代表の考え' ); ?>
                </div>
            </div>
        </section>
        <?php hachi_cd_contact_dark(); ?>
    </main>
    <?php
}

function hachi_v3_render_about(): void {
    ?>
    <main id="main-content" class="cd-page cd-brand">
        <section class="cd-page-hero">
            <div class="cd-container">
                <p class="cd-brand-label">PHILOSOPHY</p>
                <h1>身体の暗黙知を、<br>再現可能な判断知へ。</h1>
                <p class="cd-page-lead">人の身体を理解する。その理解を、一人の専門家の経験に留めることなく、社会に活かしていく。それがHACHIの原点です。</p>
            </div>
        </section>
        <section class="cd-section">
            <div class="cd-container cd-narrow">
                <h2>身体に向き合うことから始まった。</h2>
                <p>身体の状態は、生活や仕事、過去の経験によって変わります。知識だけでは捉え切れない変化を、観察し、確かめ、また考える。現場での積み重ねが、HACHIの礎になっています。</p>
                <p>専門家によって判断の質が異なるという課題に向き合い、考え方や観察の根拠を残し、検証できるようにする。そこから、身体に関わる製品やサービスの可能性を広げたいと考えています。</p>
                <h2>技術は、専門性を届けるためにある。</h2>
                <p>AIやデジタル技術は、知識を広く届けるための手段です。技術にどのような知識を組み込み、何を判断できるのか。現場で確かめながら、技術の役割を考えます。</p>
            </div>
        </section>
        <section id="founder" class="cd-section cd-section--gray">
            <div class="cd-container cd-brand-split">
                <div><p class="cd-brand-label">FOUNDER</p><h2>佐々木 譲崇</h2><p>代表取締役 / アスレティックトレーナー</p></div>
                <div class="cd-copy"><h3 class="cd-brand-founder-title">一人の経験を、次の人のために。</h3>
                    <p>14年間のトレーナー実務、6年間の専門職教育、4年間のジム経営を経験してきました。身体に触れ、動きを観察し、経過を確かめる。その中で得た知識を、多くの人が活用できる形にしていくことに取り組んでいます。</p>
                    <p>身体への理解とサービスの品質を追求しながら、企業との製品開発や事業開発にもその専門性を活かしていきます。</p>
                </div>
            </div>
        </section>
        <?php hachi_cd_contact_dark(); ?>
    </main>
    <?php
}

function hachi_v3_render_service(): void {
    ?>
    <main id="main-content" class="cd-page cd-brand">
        <section class="cd-page-hero" id="development">
            <div class="cd-container">
                <p class="cd-brand-label">BUSINESS</p>
                <h1>身体の専門性を、事業の力に。</h1>
                <p class="cd-page-lead">身体に関わる製品やサービスを開発する企業へ。専門領域の知識を事業開発に活かすため、課題設定から実証までご一緒します。</p>
            </div>
        </section>
        <section class="cd-section cd-section--flush">
            <div class="cd-container">
                <div class="cd-brand-grid">
                    <article><h3>製品開発・専門顧問</h3><p>身体の構造・動作・コンディショニングを踏まえた要件整理、仕様への助言、利用場面の検討。</p></article>
                    <article><h3>事業開発・実証設計</h3><p>顧客課題の仮説、身体評価の観点、現場で確かめる指標を整理し、実証計画と改善案を設計。</p></article>
                    <article><h3>判断知・AI開発</h3><p>専門家の判断過程の整理、評価ルールと例外条件の設計、AI提案の妥当性検証を支援。</p></article>
                </div>
                <div class="cd-copy cd-brand-engagement"><h2>プロジェクトの進め方</h2><p>最初に対象製品と顧客課題を確認し、検証する範囲、成果物、契約条件を個別に決定します。開発後の評価や判断ルールの継続的な改善もご相談いただけます。</p><?php hachi_cd_more( home_url( '/contact/' ), '共同開発・専門顧問のご相談' ); ?></div>
            </div>
        </section>
        <section class="cd-section cd-section--gray" id="condition-insight">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'Condition Insight' ); ?>
                <h2>状態を、見える形にする。</h2>
                <p class="cd-page-lead">コンディション・インサイトは、社員の身体・睡眠・集中・疲労の傾向を組織で見える形にし、現場のコンディショニング指導までを一貫して支えるサービスです。</p>
            </div>
        </section>

        <section class="cd-section">
            <div class="cd-container cd-narrow">
                <h2>4つのステップ</h2>
                <div class="cd-steps">
                    <article><span>Step 1</span><h3>状態の可視化</h3><p>社員が10分以内で答える短いチェックをもとに、現在の身体・睡眠・集中・疲労の傾向を整理します。参加者本人の事前同意を取得のうえ実施します。</p></article>
                    <article><span>Step 2</span><h3>背景の仮説整理</h3><p>個別の回答をそのまま伝えるのではなく、組織全体の傾向として整理します。どのような状態の社員が多いか、経営者・管理職が把握しやすい形でまとめます。</p></article>
                    <article><span>Step 3</span><h3>コンディショニング介入</h3><p>希望する企業には、有資格スタッフが現場に入り、状態に合ったストレッチ・コンディショニング指導とセルフケアの方法をお伝えします。</p></article>
                    <article><span>Step 4</span><h3>変化の確認</h3><p>一定期間後に再評価を行い、傾向の推移を確認します。組織の傾向の変化を、経営者向けの状態傾向レポートでお届けします。</p></article>
                </div>
            </div>
        </section>

        <section class="cd-section cd-section--gray">
            <div class="cd-container cd-narrow">
                <?php hachi_cd_eyebrow( 'Scope' ); ?>
                <h2>提供する範囲</h2>
                <p>コンディション・インサイトが提供するのは「状態の可視化」と「コンディショニング指導」です。</p>
                <div class="cd-scope">
                    <div>身体・睡眠・集中・疲労の傾向の可視化</div>
                    <div>組織全体の状態傾向レポート</div>
                    <div>有資格スタッフによる現場指導</div>
                    <div>セルフケア・ストレッチの指導</div>
                </div>
            </div>
        </section>

        <?php hachi_cd_contact_dark(); ?>
    </main>
    <?php
}

function hachi_v3_render_company(): void {
    ?>
    <main id="main-content" class="cd-page">
        <section class="cd-page-hero">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'Company' ); ?>
                <h1>会社概要</h1>
            </div>
        </section>

        <section class="cd-section cd-section--flush">
            <div class="cd-container cd-narrow">
                <table class="cd-company-table">
                    <tbody>
                        <tr><th>会社名</th><td>株式会社HACHI<br>HACHI Inc.</td></tr>
                        <tr><th>代表者</th><td>佐々木 譲崇（代表取締役社長）</td></tr>
                        <tr><th>設立</th><td>2022年3月25日</td></tr>
                        <tr><th>資本金</th><td>100万円</td></tr>
                        <tr><th>所在地</th><td>〒180-0004 東京都武蔵野市吉祥寺本町 1-13-2 5F</td></tr>
                        <tr><th>事業内容</th><td>身体領域の専門知を活かした製品開発・事業開発支援<br>身体領域の専門知の構造化・判断支援に関する研究開発<br>コンディション・インサイトの提供</td></tr>
                        <tr><th>お問い合わせ</th><td><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a></td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php
}

function hachi_v3_render_contact(): void {
    ?>
    <main id="main-content" class="cd-page">
        <section class="cd-page-hero">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'Contact' ); ?>
                <h1>お問い合わせ</h1>
            </div>
        </section>

        <section class="cd-section cd-section--flush">
            <div class="cd-container cd-form-wrap">
                <p>共同開発・専門顧問、コンディション・インサイト、取材などのご相談は、下記フォームからお知らせください。</p>

                <div id="form-success" class="form-success cd-form-success" role="status" aria-live="polite" tabindex="-1">
                    <strong>お問い合わせを受け付けました。</strong><br>
                    <span>担当よりご連絡いたします。</span>
                </div>

                <form id="contact-form" class="cd-form" novalidate aria-label="お問い合わせフォーム">
                    <?php wp_nonce_field( 'hachi_nonce', 'contact_nonce' ); ?>
                    <div class="cd-field">
                        <label for="contact-cat">ご相談の種類 <span>必須</span></label>
                        <select id="contact-cat" name="contact_cat" required>
                            <?php
                            $contact_categories = function_exists( 'hachi_get_contact_categories' ) ? hachi_get_contact_categories() : [];
                            if ( $contact_categories ) :
                                foreach ( [ 'development', 'advisory', 'reboot_docs', 'media', 'recruit', 'general' ] as $category_key ) :
                                    if ( empty( $contact_categories[ $category_key ]['label'] ) ) { continue; }
                                    $category_label = $contact_categories[ $category_key ]['label'];
                                    ?>
                                    <option value="<?php echo esc_attr( $category_label ); ?>"><?php echo esc_html( $category_label ); ?></option>
                                    <?php
                                endforeach;
                            else :
                                ?>
                                <option value="コンディション・インサイトのご相談">コンディション・インサイトのご相談</option>
                                <?php
                            endif;
                            ?>
                        </select>
                    </div>
                    <input type="hidden" name="contact_timeline" value="">
                    <div class="cd-honeypot" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div class="cd-field" id="field-company">
                        <label for="contact-company">会社名 <span>必須</span></label>
                        <input type="text" id="contact-company" name="contact_company" placeholder="株式会社〇〇" maxlength="200" autocomplete="organization" required>
                    </div>
                    <div class="cd-field" id="field-name">
                        <label for="contact-name">お名前 <span>必須</span></label>
                        <input type="text" id="contact-name" name="contact_name" placeholder="山田 太郎" maxlength="100" autocomplete="name" required aria-required="true" aria-describedby="err-name">
                        <span class="form-field__error" id="err-name" role="alert">お名前をご入力ください。</span>
                    </div>
                    <div class="cd-field" id="field-email">
                        <label for="contact-email">メールアドレス <span>必須</span></label>
                        <input type="email" id="contact-email" name="contact_email" placeholder="you@example.com" maxlength="254" autocomplete="email" required aria-required="true" aria-describedby="err-email">
                        <span class="form-field__error" id="err-email" role="alert">正しいメールアドレスを入力してください。</span>
                    </div>
                    <div class="cd-field">
                        <label for="contact-phone">電話番号 <em>任意</em></label>
                        <input type="tel" id="contact-phone" name="contact_phone" placeholder="入力してください" maxlength="20" autocomplete="tel">
                    </div>
                    <div class="cd-field">
                        <label for="contact-size">従業員数</label>
                        <select id="contact-size" name="contact_size">
                            <option value="">選択してください</option>
                            <option value="〜50名">〜20名</option>
                            <option value="〜50名">20〜50名</option>
                            <option value="51〜300名">50〜100名</option>
                            <option value="51〜300名">100名以上</option>
                        </select>
                    </div>
                    <div class="cd-field" id="field-message">
                        <label for="contact-message">お問い合わせ内容</label>
                        <textarea id="contact-message" name="contact_message" rows="6" maxlength="1000" placeholder="ご相談内容をご記入ください" aria-required="true" aria-describedby="err-message"></textarea>
                        <span class="form-field__error" id="err-message" role="alert">お問い合わせ内容をご入力ください。</span>
                    </div>

                    <p class="cd-privacy-purpose">いただいた情報はお問い合わせ対応の目的にのみ利用します。詳しくはプライバシーポリシーをご確認ください。</p>
                    <label class="cd-form-privacy" id="field-privacy">
                        <input type="checkbox" name="privacy" required>
                        <span><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" target="_blank" rel="noopener">プライバシーポリシー</a>をご確認ください</span>
                        <span class="form-field__error" id="err-privacy" role="alert">プライバシーポリシーをご確認ください。</span>
                    </label>
                    <button type="submit" class="cd-btn cd-btn--dark cd-submit" id="form-submit"><span id="submit-text">送信する <?php echo hachi_cd_arrow(); ?></span></button>
                    <p id="form-general-error" class="cd-form-error" role="alert"></p>
                </form>
            </div>
        </section>
    </main>
    <?php
}

function hachi_v3_render_news(): void {
    $items = hachi_cd_news_items( 30 );
    ?>
    <main id="main-content" class="cd-page">
        <section class="cd-page-hero">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'News' ); ?>
                <h1>お知らせ</h1>
            </div>
        </section>

        <section class="cd-section cd-section--flush">
            <div class="cd-container cd-news-wrap">
                <?php if ( $items ) : ?>
                    <ol class="cd-news-list">
                        <?php foreach ( $items as $item ) : ?>
                            <?php
                            $is_note = ( $item['source'] ?? '' ) === 'note';
                            $url     = $item['url'] ?? '';
                            ?>
                            <li>
                                <a class="cd-news-item" href="<?php echo esc_url( $url ); ?>"<?php echo $is_note ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                                    <time class="cd-news-date" datetime="<?php echo esc_attr( $item['date_ts'] ? date_i18n( 'Y-m-d', (int) $item['date_ts'] ) : '' ); ?>"><?php echo esc_html( $item['date_str'] ?? '' ); ?></time>
                                    <span class="cd-news-label"><?php echo esc_html( $is_note ? 'note' : strtoupper( $item['category'] ?? 'news' ) ); ?></span>
                                    <span class="cd-news-title"><?php echo esc_html( $item['title'] ?? '' ); ?></span>
                                    <span class="cd-news-arrow" aria-hidden="true"><?php echo $is_note ? '&#8599;' : '&rarr;'; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php else : ?>
                    <p class="cd-empty">公開中のお知らせはまだありません。</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php
}

function hachi_v3_render_privacy(): void {
    ?>
    <main id="main-content" class="cd-page">
        <section class="cd-page-hero">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'Privacy' ); ?>
                <h1>プライバシーポリシー</h1>
            </div>
        </section>

        <section class="cd-section cd-section--flush">
            <div class="cd-container cd-policy">
                <p class="cd-policy-intro">株式会社HACHI（以下「当社」）は、お客様の個人情報の重要性を認識し、個人情報の保護に関する法律および関連法令を遵守するとともに、以下の方針に基づき個人情報を適切に取り扱います。</p>

                <article><h2>1. 取得する情報</h2><p>当社は、お問い合わせやサービスのご利用にあたり、以下の情報を取得することがあります。</p><ul><li>会社名・お名前・メールアドレス等、お問い合わせフォームにご入力いただく情報</li><li>サービス提供の過程で取得する、業務上必要な情報</li><li>ウェブサイトのアクセス情報（Cookie・アクセス解析により取得する利用状況）</li></ul></article>
                <article><h2>2. 利用目的</h2><ul><li>お問い合わせへの対応およびご連絡のため</li><li>サービスのご提供・ご案内・品質向上のため</li><li>ウェブサイトの改善および利用状況の把握のため</li></ul></article>
                <article><h2>3. 第三者提供</h2><p>当社は、法令に基づく場合を除き、ご本人の同意なく個人情報を第三者に提供することはありません。サービスの提供にあたり業務委託を行う場合は、適切な管理のもとで必要な範囲に限り情報を取り扱います。</p></article>
                <article><h2>4. 安全管理措置</h2><p>当社は、取得した個人情報の漏えい・滅失・毀損を防止するため、必要かつ適切な安全管理措置を講じ、取り扱う従業者・委託先に対して必要な監督を行います。</p></article>
                <article><h2>5. 開示・訂正・削除等のご請求</h2><p>ご本人からの個人情報の開示・訂正・利用停止・削除等のご請求については、<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>よりご連絡ください。ご本人であることを確認のうえ、法令に従い対応いたします。</p></article>
                <article><h2>6. 本ポリシーの改定</h2><p>当社は、法令の変更やサービス内容の変更に応じて、本ポリシーを予告なく改定することがあります。改定後の内容は本ページに掲載した時点から適用されます。</p></article>
                <article><h2>7. お問い合わせ窓口</h2><p>本ポリシーおよび個人情報の取り扱いに関するお問い合わせは、<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>よりご連絡ください。</p></article>
            </div>
        </section>
    </main>
    <?php
}

/**
 * 自動アクセス（HACHI-LeadFinder）の説明ページ。
 *
 * 当社のプログラムが企業サイトへアクセスする際、User-Agent に本ページの URL を
 * 含めて名乗る。相手サイトの運営者がアクセスログから当社を識別し、
 * 停止方法と連絡先に到達できるようにするためのページ。
 */
function hachi_v3_render_bot(): void {
    ?>
    <main id="main-content" class="cd-page">
        <section class="cd-page-hero">
            <div class="cd-container">
                <?php hachi_cd_eyebrow( 'Bot Information' ); ?>
                <h1>当社の自動アクセスについて</h1>
            </div>
        </section>

        <section class="cd-section cd-section--flush">
            <div class="cd-container cd-policy">
                <p class="cd-policy-intro">貴社サイトのアクセス記録に <strong>HACHI-LeadFinder</strong> という名前が残っていた場合、それは株式会社HACHI によるアクセスです。本ページは、そのアクセスが何であるかをご確認いただき、必要であれば停止していただくためのものです。</p>

                <article><h2>1. 何をしているか</h2><p>当社は、身体のコンディションに関するサービスを法人向けにご案内しています。ご案内をお送りする前に、<strong>公開されている連絡先が実際に掲載されているか</strong>と、<strong>営業のご連絡をお断りされていないか</strong>を確認しています。この確認のため、貴社の公式サイトの公開ページを数ページのみ閲覧しています。</p></article>

                <article><h2>2. アクセスの範囲</h2><ul><li>対象は貴社ご自身の公式サイトの公開ページのみです。ログインが必要なページには一切アクセスしません。</li><li>1 社あたり最大 4 ページまでです（トップ／お問い合わせ／会社概要／サイトポリシー）。</li><li>同一サイトへのアクセスは 5 秒以上の間隔を空け、同時に複数の接続は行いません。</li><li>当社全体で 1 日あたり 20 社・100 リクエストまでに制限しています。</li><li>robots.txt に従います。取得をお断りいただいている場合はアクセスしません。robots.txt を取得できなかった場合も、アクセスを行いません。</li></ul></article>

                <article><h2>3. 行わないこと</h2><ul><li>サイト本文の収集・保存・再配布・機械学習への利用は行いません。</li><li>画像化されたメールアドレスの文字読み取りは行いません。</li><li>意図的に崩して記載されたアドレス（<code>info(at)example.co.jp</code> 等）の復元は行いません。そうした記載は「自動的に収集しないでほしい」というご意思と受け取り、対象から外しています。</li><li>お問い合わせフォームへの自動送信は行いません。</li><li>一般のブラウザを装うことはしません。当社は常に上記の名称で名乗ります。</li></ul></article>

                <article><h2>4. アクセスを停止するには</h2><p>次のいずれの方法でも停止できます。理由のご説明は不要です。</p><p><strong>robots.txt で指定する</strong><br>貴社サイトの robots.txt に <code>User-agent: HACHI-LeadFinder</code> と <code>Disallow: /</code> を記載していただければ、以後アクセスしません。</p><p><strong>サイト上で営業のご連絡をお断りいただく</strong><br>「営業目的のお問い合わせはお断りします」等の記載を確認した場合、ご案内の送付対象から自動的に除外します。</p><p><strong>ご連絡いただく</strong><br><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>より「自動アクセスについて」としてご一報ください。対象から除外いたします。</p></article>

                <article><h2>5. 記録する情報について</h2><p>当社が記録するのは、公開されている法人の連絡先と、それがどのページに掲載されていたかの記録のみです。個人の氏名を含むメールアドレスは対象から除外しています。個人情報の取り扱いについては<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">プライバシーポリシー</a>をご覧ください。</p></article>

                <article><h2>6. 運営者</h2><p>株式会社HACHI<br>〒180-0004 東京都武蔵野市吉祥寺本町1-13-2 5F</p></article>
            </div>
        </section>
    </main>
    <?php
}
