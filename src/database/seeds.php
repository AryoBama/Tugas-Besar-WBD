<?php

if (php_sapi_name() !== 'cli') {
    die("Skrip haurs dijalankan di CLI.");
}

require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '../../autoload.php';

use App\Core\Database;
use Faker\Factory as FakerFactory;

$numUsers = 10000;
$numCategories = 5;
$numSubCategoriesPerRoot = 3;
$numStores = 80;
$numProductsPerStore = 100;

echo "Memulai proses seeding...\n";

try {
    $db = Database::getConnection();
    echo "Koneksi database berhasil.\n";

    $faker = FakerFactory::create('id_ID');
    echo "Faker diinisialisasi.\n";

    echo "Membersihkan data lama\n";
    $db->exec("TRUNCATE TABLE order_items, orders, category_items, cart_items, products, categories, stores, users RESTART IDENTITY CASCADE;");
    
    echo "Membuat kategori...\n";
    $categoryIds = [];
    $subCategoryIds = [];
    for ($i = 0; $i < $numCategories; $i++) {
        $stmt = $db->prepare("INSERT INTO categories (name) VALUES (?) RETURNING category_id");
        $stmt->execute([$faker->unique()->word . ' Pokok']);
        $rootCatId = $stmt->fetchColumn();
        $categoryIds[] = $rootCatId;

        // Buat sub-kategori
        for ($j = 0; $j < $numSubCategoriesPerRoot; $j++) {
             $stmtSub = $db->prepare("INSERT INTO categories (name) VALUES (?) RETURNING category_id");
             $stmtSub->execute([$faker->unique()->word]);
             $subCatId = $stmtSub->fetchColumn();
             $subCategoryIds[] = $subCatId;
        }
    }
    $faker->unique(true);
    echo count($categoryIds) . " kategori root dan " . count($subCategoryIds) . " sub-kategori dibuat.\n";
    $allCategoryIds = array_merge($categoryIds, $subCategoryIds);

    echo "Membuat users...\n";
    $userIds = ['BUYER' => [], 'SELLER' => []];
    $numSellers = $numStores;
    $numBuyers = $numUsers - $numSellers;

    for ($i = 0; $i < $numUsers; $i++) {
        $role = ($i < $numSellers) ? 'SELLER' : 'BUYER';
        $stmt = $db->prepare("INSERT INTO users (email, password, role, name, address, balance) 
                             VALUES (?, ?, ?, ?, ?, ?) RETURNING user_id");
        $stmt->execute([
            $faker->unique()->safeEmail,
            password_hash('password', PASSWORD_DEFAULT),
            $role,
            $faker->name,
            $faker->address,
            ($role === 'BUYER') ? $faker->numberBetween(50000, 1000000) : 0
        ]);
        $userIds[$role][] = $stmt->fetchColumn();
    }
    $faker->unique(true);
    echo count($userIds['SELLER']) . " SELLERs dan " . count($userIds['BUYER']) . " BUYERs dibuat.\n";


    echo "Membuat stores...\n";
    $storeIds = [];
    $availableSellerIds = $userIds['SELLER'];
    shuffle($availableSellerIds);

    for ($i = 0; $i < $numStores; $i++) {
        $sellerId = array_pop($availableSellerIds);
        $stmt = $db->prepare("INSERT INTO stores (user_id, store_name, store_description, store_logo_path, balance) 
                             VALUES (?, ?, ?, ?, ?) RETURNING store_id");
        $stmt->execute([
            $sellerId,
            $faker->unique()->company,
            $faker->paragraph,
            'uploads/stores/default_logo.png',
            0
        ]);
        $storeIds[] = $stmt->fetchColumn();
    }
    $faker->unique(true);
    echo count($storeIds) . " stores dibuat.\n";

    echo "Membuat products dan category_items...\n";
    $totalProducts = 0;
    foreach ($storeIds as $storeId) {
        for ($i = 0; $i < $numProductsPerStore; $i++) {
            $stmtProd = $db->prepare("INSERT INTO products (store_id, product_name, description, price, stock, main_image_path) 
                                     VALUES (?, ?, ?, ?, ?, ?) RETURNING product_id");
            $stmtProd->execute([
                $storeId,
                $faker->sentence(3), // Nama produk pendek
                '<p>' . implode('</p><p>', $faker->paragraphs(2)) . '</p>',
                $faker->numberBetween(10000, 5000000),
                $faker->numberBetween(0, 100),
                'uploads/products/default_product.jpg'
            ]);
            $productId = $stmtProd->fetchColumn();
            $totalProducts++;

            $randomSubCategoryId = $subCategoryIds[array_rand($subCategoryIds)];
            $stmtCatItem = $db->prepare("INSERT INTO category_items (category_id, product_id) VALUES (?, ?)");
            $stmtCatItem->execute([$randomSubCategoryId, $productId]);
        }
    }
    echo $totalProducts . " products dibuat dan dihubungkan ke kategori.\n";


    echo "\nProses seeding selesai.\n";

} catch (PDOException $e) {
    die("Error database: " . $e->getMessage() . "\n");
} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}