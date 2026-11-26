<?php
$team = json_decode(json_encode([
    'eyebrow' => 'Our Team',
    'title' => 'The people behind <em>your journey.</em>',
    'desc' => 'Meet the faces helping bring your private Bali travel plans to life.',
    'members' => [
        ['name' => 'Mega', 'role' => 'Founder of Affordable Bali Tours', 'image' => 'https://jwc.gotra-resources.my.id/web-upload/1777120833-25-04-2026-8I0KD9n5OiNmZz1yUvqBV42RFYXksWh3.webp'],
        ['name' => 'Angga', 'role' => 'Operational Manager', 'image' => 'https://jwc.gotra-resources.my.id/web-upload/1777120834-25-04-2026-5b149DYBRMgLpUFTWSjHAQ6rkfzGuy38.webp'],
    ],
]));
?>

<style>
    .team-section {
        background: var(--white);

        & .team-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 40px;
            margin-bottom: 48px;

            @media (max-width: 991.98px) {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }
        }

        & .team-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 380px));
            justify-content: center;
            gap: 30px;

            @media (max-width: 767.98px) {
                grid-template-columns: minmax(0, 380px);
            }
        }

        & .team-photo {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            height: 380px;
            overflow: hidden;
            border-radius: 180px 180px 15px 15px;
            background: linear-gradient(150deg, #ece6e0, #dad7d1);

            & img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                object-position: center bottom;
                transition: transform .5s ease;
            }

            @media (max-width: 991.98px) {
                height: 340px;
            }
        }

        & .team-card:hover .team-photo img {
            transform: scale(1.04);
        }

        & .team-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 17px;

            & h3 {
                margin: 0 0 4px;
                font-size: 25px;
            }

            & span {
                font-size: 11px;
                color: #929a9f;
            }
        }

        & .team-icon {
            display: grid;
            place-items: center;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            border: 1px solid #ddd7d3;
            border-radius: 50%;
            font-size: 14px;
            color: var(--coral-strong);
        }
    }
</style>

<section class="section-space team-section" id="team" data-reveal-section>
    <div class="container-global">
        <div class="team-head">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $team->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $team->title ?></h2>
            </div>
            <p class="section-side-copy" data-reveal><?= $team->desc ?></p>
        </div>
        <div class="team-grid">
            <?php foreach ($team->members as $member): ?>
                <article class="team-card" data-reveal-card data-hover-lift>
                    <div class="team-photo">
                        <img src="<?= $member->image ?>" alt="<?= $member->name ?>, <?= $member->role ?>" loading="lazy">
                    </div>
                    <div class="team-label">
                        <div>
                            <h3><?= $member->name ?></h3>
                            <span><?= $member->role ?></span>
                        </div>
                        <span class="team-icon"><i class="fa-regular fa-user"></i></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
