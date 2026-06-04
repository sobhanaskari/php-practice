<?php
$users = [
    ['name' => 'حسین', 'family' => 'اردلانی', 'age' => 32, 'phone' => '09104456789', 'status' => 'active'],
    ['name' => 'رضا', 'family' => 'رحمانی', 'age' => 29, 'phone' => '09023458469', 'status' => 'active'],
    ['name' => 'سجاد', 'family' => 'سعیدی', 'age' => 45, 'phone' => '09193459519', 'status' => 'inactive'],
    ['name' => 'رسول', 'family' => 'جعفری', 'age' => 19, 'phone' => '09092586493', 'status' => 'active'],
    ['name' => 'اکبر', 'family' => 'اکبری', 'age' => 45, 'phone' => '09012586493', 'status' => 'active'],
    ['name' => 'زهرا', 'family' => 'صادقی', 'age' => 18, 'phone' => '09062586493', 'status' => 'inactive'],
    ['name' => 'موسی', 'family' => 'مسلمی', 'age' => 24, 'phone' => '09072586493', 'status' => 'active'],
    ['name' => 'آرش', 'family' => 'مجد', 'age' => 15, 'phone' => '09042586493', 'status' => 'active'],
    ['name' => 'جعفر', 'family' => 'پاسبان', 'age' => 44, 'phone' => '09062686493', 'status' => 'inactive'],
    ['name' => 'مصطفی', 'family' => 'تقی پور', 'age' => 24, 'phone' => '09096586493', 'status' => 'active'],
    ['name' => 'نیما', 'family' => 'جعفرپور', 'age' => 18, 'phone' => '09842586493', 'status' => 'active'],
];

if(isset ($_GET['search']) && !empty($_GET['search']) ){
    $search = $_GET['search'];
    $users = array_filter($users, function($user) use ($search){
        return (strpos($user['name'], $search) !== false) || (strpos($user['family'], $search) !== false) || (strpos($user['phone'], $search) !== false);
    });
}

// sort by age
if(isset ($_GET['age']) && $_GET['age'] == true){
    usort($users, fn($x, $y) => ($x['age'] <=> $y['age']));
}

// pagination
if(isset ($_GET['page']) ){
    $page = $_GET['page'];
}else {$page = 1;}
$page_items = 2;
$page_count = ceil(count($users) / $page_items);

$offset = ($page - 1) * $page_items;
$paged_users = array_slice($users, $offset, $page_items);
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Html in Loops</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="https://dl.daneshjooyar.com/mvie/Moodi_Hamed/assets/css/font-yekanbakh-vf.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="table-container">

            <form action="" method="GET" class="table-filters mb-4 row">
                <div class="col-3">
                    <div class="form-group">
                        <label for="search">جستجو</label>
                        <input type="search" name="search" class="form-control" id="search">
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="status">وضعیت</label>
                        <select name="status" id="status" class="form-control">
                            <option value="active">فعال</option>
                            <option value="inactive">غیر فعال</option>
                        </select>
                    </div>
                </div>
                <div class="col-3">
                    <br>
                    <button class="btn btn-primary" type="submit">اعمال فیلتر</button>
                </div>
            </form><!--.table-filters-->

            <table class="table table-hover table-striped table-responsive">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نام</th>
                    <th scope="col">نام خانوادگی</th>
                    <th scope="col">تلفن</th>
                    <th scope="col">
                        <a href="<?php echo ( isset($_GET['page']) && ! isset($_GET['age'])) ? '?'.$_SERVER['QUERY_STRING'].'&age=true' : '?age=true'; ?>" class="order">
                            سن
                        </a>
                    </th>
                    <th scope="col">وضعیت</th>
                </tr>
                </thead>
                <tbody>
				<?php foreach($paged_users as $index => $user) : ?>
                <tr>
                    <th scope="row"><?php echo $offset+$index+1; ?></th>
                    <td><?php echo $user['name'] ?></td>
                    <td><?php echo $user['family'] ?></td>
                    <td><?php echo $user['phone'] ?></td>
                    <td><?php echo $user['age'] ?></td>
                    <td>
                        <span class="badge text-bg-<?php echo ($user['status'] == 'active') ? 'success' : 'danger' ?>">
                            <?php echo ($user['status'] == 'active') ? 'فعال' : 'غیرفعال' ?>
                        </span>
                    </td>
                </tr>
				<?php endforeach; ?>
                </tbody>
            </table>

            <nav>
                <ul class="pagination">
                    <li class="page-item <?php echo ($page > 1) ? '' : 'disabled'; ?>">
                        <a class="page-link" <?php echo ($page > 1) ? 'href="?page='.($page-1).'"' : '' ;?>>Previous</a>
                    </li>
                    
                    <?php for ( $i=1;$i <= $page_count; $i++ ) : ?>
                        <?php if ($page == $i) : ?>
                            <li class="page-item active" aria-current="page">
                                <span class="page-link"><?php echo $page; ?></span>
                            </li>
                        <?php else : ?>
                            <li class="page-item"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <li class="page-item <?php echo ($page < $page_count) ? '' : 'disabled'; ?>">
                        <a class="page-link" <?php echo ($page < $page_count) ? 'href="?page='.($page+1).'"' : '' ;?>>Next</a>
                    </li>
                </ul>
            </nav>

        </div>

    </div>
</body>
</html>