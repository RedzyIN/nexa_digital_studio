<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$servicesTotal = ServiceRepository::countAll();
$servicesPublished = ServiceRepository::countPublished();
$projectsTotal = PortfolioRepository::countAll();
$projectsPublished = PortfolioRepository::countPublished();
$messagesTotal = MessageRepository::countAll();
$messagesNew = MessageRepository::countNew();
$recentMessages = MessageRepository::recent(5);

$adminPage = 'dashboard';
$adminTitle = 'Dashboard';
$adminDescription = 'Ringkasan konten dan pesan terbaru website Nexa Digital Studio.';
$unreadMessages = $messagesNew;

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    <?php
    $statIcon = 'briefcase';
    $statLabel = 'Layanan published';
    $statValue = $servicesPublished . ' / ' . $servicesTotal;
    $statHint = 'Termasuk layanan draft';
    $statTone = 'accent';
    require dirname(__DIR__, 2) . '/app/views/components/stat-card.php';

    $statIcon = 'folder';
    $statLabel = 'Proyek published';
    $statValue = $projectsPublished . ' / ' . $projectsTotal;
    $statHint = 'Proyek draft tidak tampil di situs';
    $statTone = 'navy';
    require dirname(__DIR__, 2) . '/app/views/components/stat-card.php';

    $statIcon = 'inbox';
    $statLabel = 'Total pesan';
    $statValue = $messagesTotal;
    $statHint = 'Seluruh pesan formulir kontak';
    $statTone = 'navy';
    require dirname(__DIR__, 2) . '/app/views/components/stat-card.php';

    $statIcon = 'bell';
    $statLabel = 'Pesan baru';
    $statValue = $messagesNew;
    $statHint = 'Belum dibaca';
    $statTone = 'accent';
    require dirname(__DIR__, 2) . '/app/views/components/stat-card.php';
    ?>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="card min-w-0 overflow-hidden xl:col-span-2" aria-labelledby="recent-messages-title">
        <div class="flex items-center justify-between gap-4 border-b border-navy-100 px-5 py-4">
            <div>
                <h2 id="recent-messages-title" class="text-base font-semibold text-navy-950">Pesan terbaru</h2>
                <p class="text-xs text-navy-500">Lima pesan terakhir dari formulir kontak.</p>
            </div>
            <a href="messages.php" class="btn-secondary btn-sm">Lihat semua</a>
        </div>

        <?php if ($recentMessages === []): ?>
            <div class="p-5">
                <?php
                $emptyIcon = 'inbox';
                $emptyTitle = 'Belum ada pesan';
                $emptyDescription = 'Pesan dari formulir kontak akan tampil di sini.';
                require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
                ?>
            </div>
        <?php else: ?>
            <div class="divide-y divide-navy-100 md:hidden">
                <?php foreach ($recentMessages as $message): ?>
                    <a href="message-detail.php?id=<?= (int) $message['id'] ?>" class="block px-5 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-navy-900"><?= e($message['name']) ?></p>
                                <p class="truncate text-xs text-navy-500"><?= e($message['email']) ?></p>
                            </div>
                            <?= nexa_status_badge((string) $message['status']) ?>
                        </div>
                        <p class="mt-3 truncate text-sm text-navy-700"><?= e($message['subject']) ?></p>
                        <p class="mt-1 text-xs text-navy-500"><?= format_date($message['created_at']) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="table-admin table-fixed">
                    <thead>
                        <tr>
                            <th scope="col" class="w-[230px]">Pengirim</th>
                            <th scope="col">Subjek</th>
                            <th scope="col" class="w-[110px]">Tanggal</th>
                            <th scope="col" class="w-[118px]">Status</th>
                            <th scope="col" class="w-[64px]"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentMessages as $message): ?>
                            <tr>
                                <td>
                                    <div class="min-w-0" title="<?= e($message['name']) ?> &lt;<?= e($message['email']) ?>&gt;">
                                        <p class="truncate font-semibold text-navy-900"><?= e($message['name']) ?></p>
                                        <p class="truncate text-xs text-navy-500"><?= e($message['email']) ?></p>
                                    </div>
                                </td>
                                <td class="truncate" title="<?= e($message['subject']) ?>"><?= e($message['subject']) ?></td>
                                <td class="whitespace-nowrap text-xs text-navy-500"><?= format_date($message['created_at']) ?></td>
                                <td><?= nexa_status_badge((string) $message['status']) ?></td>
                                <td class="text-right">
                                    <a href="message-detail.php?id=<?= (int) $message['id'] ?>" class="icon-btn h-8 w-8" aria-label="Buka pesan dari <?= e($message['name']) ?>">
                                        <?= nexa_icon('eye', 'h-4 w-4') ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="min-w-0 space-y-6">
        <section class="card p-5" aria-labelledby="quick-actions-title">
            <h2 id="quick-actions-title" class="text-base font-semibold text-navy-950">Aksi cepat</h2>
            <div class="mt-4 grid gap-2">
                <a href="service-form.php" class="flex items-center justify-between rounded-xl border border-navy-100 px-4 py-3 text-sm font-semibold text-navy-800 transition hover:border-accent-200 hover:bg-accent-50/40">
                    <span class="flex items-center gap-2.5">
                        <?= nexa_icon('plus', 'h-4 w-4 text-accent-600') ?>
                        Tambah layanan
                    </span>
                    <?= nexa_icon('arrow-right', 'h-4 w-4 text-navy-400') ?>
                </a>
                <a href="portfolio-form.php" class="flex items-center justify-between rounded-xl border border-navy-100 px-4 py-3 text-sm font-semibold text-navy-800 transition hover:border-accent-200 hover:bg-accent-50/40">
                    <span class="flex items-center gap-2.5">
                        <?= nexa_icon('plus', 'h-4 w-4 text-accent-600') ?>
                        Tambah proyek
                    </span>
                    <?= nexa_icon('arrow-right', 'h-4 w-4 text-navy-400') ?>
                </a>
                <a href="faq-form.php" class="flex items-center justify-between rounded-xl border border-navy-100 px-4 py-3 text-sm font-semibold text-navy-800 transition hover:border-accent-200 hover:bg-accent-50/40">
                    <span class="flex items-center gap-2.5">
                        <?= nexa_icon('plus', 'h-4 w-4 text-accent-600') ?>
                        Tambah FAQ
                    </span>
                    <?= nexa_icon('arrow-right', 'h-4 w-4 text-navy-400') ?>
                </a>
            </div>
        </section>

        <section class="card p-5" aria-labelledby="content-status-title">
            <h2 id="content-status-title" class="text-base font-semibold text-navy-950">Status konten</h2>
            <dl class="mt-4 space-y-4 text-sm">
                <?php foreach ([
                    'Layanan' => [$servicesPublished, $servicesTotal],
                    'Portofolio' => [$projectsPublished, $projectsTotal],
                ] as $label => [$published, $total]): ?>
                    <div>
                        <div class="flex items-center justify-between">
                            <dt class="text-navy-600"><?= $label ?></dt>
                            <dd class="text-xs font-semibold text-navy-800"><?= $published ?> published / <?= $total ?> total</dd>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-navy-100">
                            <div class="h-full rounded-full bg-accent-500" style="width: <?= $total > 0 ? (int) round($published / $total * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="card p-5" aria-labelledby="needs-review-title">
            <h2 id="needs-review-title" class="text-base font-semibold text-navy-950">Perlu ditinjau</h2>
            <p class="text-xs text-navy-500">Konten yang belum tampil di situs publik.</p>
            <ul class="mt-4 space-y-2 text-sm">
                <?php foreach ([
                    ['label' => 'Pesan baru', 'count' => $messagesNew, 'href' => 'messages.php?status=new'],
                    ['label' => 'Layanan draft', 'count' => $servicesTotal - $servicesPublished, 'href' => 'services.php?status=draft'],
                    ['label' => 'Proyek draft', 'count' => $projectsTotal - $projectsPublished, 'href' => 'portfolio.php?status=draft'],
                ] as $review): ?>
                    <li>
                        <a href="<?= e($review['href']) ?>" class="flex items-center justify-between rounded-xl border border-navy-100 px-4 py-2.5 text-navy-800 transition hover:border-accent-200 hover:bg-accent-50/40">
                            <span><?= e($review['label']) ?></span>
                            <span class="text-xs font-semibold text-navy-500"><?= (int) $review['count'] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
