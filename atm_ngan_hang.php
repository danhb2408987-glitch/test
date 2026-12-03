<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ct206h_nganhang";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Loi ket noi MySQL: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function khoiTaoDatabase($conn, $dbname) {
    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($dbname);

    $conn->query("CREATE TABLE IF NOT EXISTS KhachHang (
        MaKH INT AUTO_INCREMENT PRIMARY KEY,
        HoTen VARCHAR(100) NOT NULL,
        CCCD VARCHAR(20) UNIQUE NOT NULL,
        SoDienThoai VARCHAR(15) NOT NULL
    ) ENGINE=InnoDB");

    $conn->query("CREATE TABLE IF NOT EXISTS TaiKhoan (
        SoTK VARCHAR(20) PRIMARY KEY,
        MaKH INT NOT NULL,
        LoaiTK ENUM('Thuong', 'VIP') DEFAULT 'Thuong',
        SoDu DECIMAL(15,2) NOT NULL DEFAULT 0,
        TrangThai ENUM('HoatDong', 'BiKhoa') DEFAULT 'HoatDong',
        FOREIGN KEY (MaKH) REFERENCES KhachHang(MaKH) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    $conn->query("CREATE TABLE IF NOT EXISTS GiaoDich (
        MaGD INT AUTO_INCREMENT PRIMARY KEY,
        SoTKGui VARCHAR(20) NULL,
        SoTKNhan VARCHAR(20) NULL,
        LoaiGD ENUM('NapTien', 'RutTien', 'ChuyenTien') NOT NULL,
        SoTien DECIMAL(15,2) NOT NULL,
        PhiGD DECIMAL(15,2) DEFAULT 0,
        NgayGD DATETIME DEFAULT CURRENT_TIMESTAMP,
        NoiDung VARCHAR(255)
    ) ENGINE=InnoDB");

    $conn->query("DROP FUNCTION IF EXISTS fn_TinhPhiGiaoDich");
    $conn->query("CREATE FUNCTION fn_TinhPhiGiaoDich(p_LoaiTK VARCHAR(10), p_SoTien DECIMAL(15,2))
        RETURNS DECIMAL(15,2)
        DETERMINISTIC
        BEGIN
            IF p_LoaiTK = 'VIP' THEN
                RETURN 0;
            ELSE
                RETURN 5000;
            END IF;
        END");

    $conn->query("DROP TRIGGER IF EXISTS trg_KiemTraSoDu_BeforeUpdate");
    $conn->query("CREATE TRIGGER trg_KiemTraSoDu_BeforeUpdate
        BEFORE UPDATE ON TaiKhoan
        FOR EACH ROW
        BEGIN
            IF NEW.SoDu < 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So du tai khoan khong duoc phep am!';
            END IF;
        END");

    $conn->query("DROP PROCEDURE IF EXISTS sp_NapTien");
    $conn->query("CREATE PROCEDURE sp_NapTien(IN p_SoTK VARCHAR(20), IN p_SoTien DECIMAL(15,2))
        BEGIN
            DECLARE v_TrangThai VARCHAR(20);
            SELECT TrangThai INTO v_TrangThai FROM TaiKhoan WHERE SoTK = p_SoTK;
            IF v_TrangThai IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tai khoan khong ton tai!';
            ELSEIF v_TrangThai = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien nap phai lon hon 0!';
            ELSE
                UPDATE TaiKhoan SET SoDu = SoDu + p_SoTien WHERE SoTK = p_SoTK;
                INSERT INTO GiaoDich(SoTKNhan, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTK, 'NapTien', p_SoTien, 0, 'Nap tien tai quay/ATM');
            END IF;
        END");

    $conn->query("DROP PROCEDURE IF EXISTS sp_RutTien");
    $conn->query("CREATE PROCEDURE sp_RutTien(IN p_SoTK VARCHAR(20), IN p_SoTien DECIMAL(15,2))
        BEGIN
            DECLARE v_TrangThai VARCHAR(20);
            DECLARE v_LoaiTK VARCHAR(10);
            DECLARE v_Phi DECIMAL(15,2);
            SELECT TrangThai, LoaiTK INTO v_TrangThai, v_LoaiTK FROM TaiKhoan WHERE SoTK = p_SoTK;
            IF v_TrangThai IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tai khoan khong ton tai!';
            ELSEIF v_TrangThai = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien rut phai lon hon 0!';
            ELSE
                SET v_Phi = fn_TinhPhiGiaoDich(v_LoaiTK, p_SoTien);
                UPDATE TaiKhoan SET SoDu = SoDu - (p_SoTien + v_Phi) WHERE SoTK = p_SoTK;
                INSERT INTO GiaoDich(SoTKGui, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTK, 'RutTien', p_SoTien, v_Phi, 'Rut tien ATM');
            END IF;
        END");

    $conn->query("DROP PROCEDURE IF EXISTS sp_ChuyenTien");
    $conn->query("CREATE PROCEDURE sp_ChuyenTien(
        IN p_SoTKGui VARCHAR(20),
        IN p_SoTKNhan VARCHAR(20),
        IN p_SoTien DECIMAL(15,2),
        IN p_NoiDung VARCHAR(255)
    )
        BEGIN
            DECLARE v_TrangThaiGui VARCHAR(20);
            DECLARE v_TrangThaiNhan VARCHAR(20);
            DECLARE v_LoaiTKGui VARCHAR(10);
            DECLARE v_Phi DECIMAL(15,2);
            DECLARE EXIT HANDLER FOR SQLEXCEPTION
            BEGIN
                ROLLBACK;
                RESIGNAL;
            END;

            IF p_SoTKGui = p_SoTKNhan THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Khong the chuyen tien cho chinh minh!';
            END IF;

            SELECT TrangThai, LoaiTK INTO v_TrangThaiGui, v_LoaiTKGui FROM TaiKhoan WHERE SoTK = p_SoTKGui;
            SELECT TrangThai INTO v_TrangThaiNhan FROM TaiKhoan WHERE SoTK = p_SoTKNhan;

            IF v_TrangThaiGui IS NULL OR v_TrangThaiNhan IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan gui hoac nhan khong ton tai!';
            ELSEIF v_TrangThaiGui = 'BiKhoa' OR v_TrangThaiNhan = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mot trong hai tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien chuyen phai lon hon 0!';
            END IF;

            SET v_Phi = fn_TinhPhiGiaoDich(v_LoaiTKGui, p_SoTien);

            START TRANSACTION;
                UPDATE TaiKhoan SET SoDu = SoDu - (p_SoTien + v_Phi) WHERE SoTK = p_SoTKGui;
                UPDATE TaiKhoan SET SoDu = SoDu + p_SoTien WHERE SoTK = p_SoTKNhan;
                INSERT INTO GiaoDich(SoTKGui, SoTKNhan, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTKGui, p_SoTKNhan, 'ChuyenTien', p_SoTien, v_Phi, p_NoiDung);
            COMMIT;
        END");

    $res = $conn->query("SELECT COUNT(*) AS c FROM KhachHang");
    if ($res->fetch_assoc()['c'] == 0) {
        $conn->query("INSERT INTO KhachHang (HoTen, CCCD, SoDienThoai) VALUES
            ('Nguyen Van An', '092206001111', '0901234567'),
            ('Tran Thi Bich', '092206002222', '0912345678'),
            ('Le Hoang Nam', '092206003333', '0987654321')");
        $conn->query("INSERT INTO TaiKhoan (SoTK, MaKH, LoaiTK, SoDu, TrangThai) VALUES
            ('1001', 1, 'VIP', 10000000, 'HoatDong'),
            ('1002', 2, 'Thuong', 3000000, 'HoatDong'),
            ('1003', 3, 'Thuong', 500000, 'HoatDong')");
        $conn->query("INSERT INTO GiaoDich (SoTKGui, SoTKNhan, LoaiGD, SoTien, PhiGD, NoiDung) VALUES
            (NULL, '1001', 'NapTien', 10000000, 0, 'Nap tien khoi tao tai khoan'),
            ('1001', '1002', 'ChuyenTien', 500000, 0, 'Chuyen tien hoc phi')");
    }
}

khoiTaoDatabase($conn, $dbname);

$thongBao = "";
$loaiTB = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'mo_tk') {
            $hoten = $conn->real_escape_string(trim($_POST['hoten']));
            $cccd = $conn->real_escape_string(trim($_POST['cccd']));
            $sdt = $conn->real_escape_string(trim($_POST['sdt']));
            $sotk = $conn->real_escape_string(trim($_POST['sotk']));
            $loaitk = $_POST['loaitk'] === 'VIP' ? 'VIP' : 'Thuong';
            $sodu = floatval($_POST['sodu']);

            $conn->begin_transaction();
            $conn->query("INSERT INTO KhachHang (HoTen, CCCD, SoDienThoai) VALUES ('$hoten', '$cccd', '$sdt')");
            $makh = $conn->insert_id;
            $conn->query("INSERT INTO TaiKhoan (SoTK, MaKH, LoaiTK, SoDu) VALUES ('$sotk', $makh, '$loaitk', $sodu)");
            $conn->commit();
            $thongBao = "Mo thanh cong tai khoan $sotk cho khach hang $hoten!";
        }

        if ($action === 'nap_tien') {
            $sotk = $conn->real_escape_string($_POST['sotk']);
            $sotien = floatval($_POST['sotien']);
            $conn->query("CALL sp_NapTien('$sotk', $sotien)");
            $thongBao = "Nap thanh cong " . number_format($sotien) . " VND vao TK $sotk!";
        }

        if ($action === 'rut_tien') {
            $sotk = $conn->real_escape_string($_POST['sotk']);
            $sotien = floatval($_POST['sotien']);
            $conn->query("CALL sp_RutTien('$sotk', $sotien)");
            $thongBao = "Rut thanh cong " . number_format($sotien) . " VND tu TK $sotk!";
        }

        if ($action === 'chuyen_tien') {
            $tkgui = $conn->real_escape_string($_POST['tkgui']);
            $tknhan = $conn->real_escape_string($_POST['tknhan']);
            $sotien = floatval($_POST['sotien']);
            $noidung = $conn->real_escape_string(trim($_POST['noidung']));
            $conn->query("CALL sp_ChuyenTien('$tkgui', '$tknhan', $sotien, '$noidung')");
            $thongBao = "Chuyen thanh cong " . number_format($sotien) . " VND tu TK $tkgui sang TK $tknhan!";
        }

        if ($action === 'doi_trang_thai') {
            $sotk = $conn->real_escape_string($_POST['sotk']);
            $tt = $_POST['trangthai'] === 'BiKhoa' ? 'BiKhoa' : 'HoatDong';
            $conn->query("UPDATE TaiKhoan SET TrangThai = '$tt' WHERE SoTK = '$sotk'");
            $thongBao = "Da cap nhat trang thai TK $sotk thanh '$tt'!";
        }
    } catch (Exception $e) {
        @$conn->rollback();
        $thongBao = $e->getMessage();
        $loaiTB = "danger";
    }
}

$dsTK = $conn->query("SELECT tk.*, kh.HoTen, kh.CCCD, kh.SoDienThoai FROM TaiKhoan tk JOIN KhachHang kh ON tk.MaKH = kh.MaKH ORDER BY tk.SoTK ASC");
$dsGD = $conn->query("SELECT * FROM GiaoDich ORDER BY MaGD DESC LIMIT 15");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>He Thong Quan Ly Ngan Hang ATM</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #222; }
        .container { max-width: 1150px; margin: auto; }
        h1 { background: #1e3a8a; color: #fff; padding: 15px 20px; border-radius: 6px; font-size: 20px; margin-top: 0; }
        .alert { padding: 12px 15px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .grid-5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .card { background: #fff; padding: 14px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        .card h3 { margin-top: 0; font-size: 14px; color: #1e3a8a; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; }
        button { width: 100%; padding: 8px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); font-size: 13px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
        th { background: #1e40af; color: #fff; }
        .badge-ok { background: #dcfce7; color: #166534; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
        .badge-lock { background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>HE THONG QUAN LY NGAN HANG ATM - DO AN CT206H</h1>

    <?php if ($thongBao): ?>
        <div class="alert alert-<?= $loaiTB ?>"><?= htmlspecialchars($thongBao) ?></div>
    <?php endif; ?>

    <div class="grid-5">
        <div class="card">
            <h3>1. Mo tai khoan moi</h3>
            <form method="POST">
                <input type="hidden" name="action" value="mo_tk">
                <input type="text" name="hoten" placeholder="Ho ten khach hang" required>
                <input type="text" name="cccd" placeholder="So CCCD" required>
                <input type="text" name="sdt" placeholder="So dien thoai" required>
                <input type="text" name="sotk" placeholder="So TK moi (VD: 1004)" required>
                <select name="loaitk">
                    <option value="Thuong">Loai: Thuong (Phi 5k)</option>
                    <option value="VIP">Loai: VIP (Mien phi)</option>
                </select>
                <input type="number" name="sodu" placeholder="So du ban dau" value="1000000" required>
                <button type="submit">Mo Tai Khoan</button>
            </form>
        </div>

        <div class="card">
            <h3>2. Nap tien</h3>
            <form method="POST">
                <input type="hidden" name="action" value="nap_tien">
                <input type="text" name="sotk" placeholder="So tai khoan (VD: 1001)" required>
                <input type="number" name="sotien" placeholder="So tien nap (VND)" required>
                <button type="submit" style="background:#059669;">Nap Tien</button>
            </form>
        </div>

        <div class="card">
            <h3>3. Rut tien ATM</h3>
            <form method="POST">
                <input type="hidden" name="action" value="rut_tien">
                <input type="text" name="sotk" placeholder="So tai khoan (VD: 1002)" required>
                <input type="number" name="sotien" placeholder="So tien rut (VND)" required>
                <button type="submit" style="background:#d97706;">Rut Tien</button>
            </form>
        </div>

        <div class="card">
            <h3>4. Chuyen tien noi bo</h3>
            <form method="POST">
                <input type="hidden" name="action" value="chuyen_tien">
                <input type="text" name="tkgui" placeholder="Tu so TK (VD: 1001)" required>
                <input type="text" name="tknhan" placeholder="Den so TK (VD: 1002)" required>
                <input type="number" name="sotien" placeholder="So tien chuyen" required>
                <input type="text" name="noidung" placeholder="Noi dung chuyen khoan" value="Chuyen tien ATM" required>
                <button type="submit" style="background:#7c3aed;">Chuyen Tien</button>
            </form>
        </div>

        <div class="card">
            <h3>5. Khoa / Mo khoa TK</h3>
            <form method="POST">
                <input type="hidden" name="action" value="doi_trang_thai">
                <input type="text" name="sotk" placeholder="So tai khoan (VD: 1003)" required>
                <select name="trangthai">
                    <option value="BiKhoa">Khoa tai khoan (BiKhoa)</option>
                    <option value="HoatDong">Mo khoa (HoatDong)</option>
                </select>
                <button type="submit" style="background:#dc2626;">Cap Nhat Trang Thai</button>
            </form>
        </div>
    </div>

    <h3>Danh sach Tai khoan Ngan hang</h3>
    <table>
        <tr>
            <th>So TK</th><th>Chu Tai Khoan</th><th>CCCD</th><th>SDT</th><th>Loai TK</th><th>So Du (VND)</th><th>Trang Thai</th>
        </tr>
        <?php while ($r = $dsTK->fetch_assoc()): ?>
        <tr>
            <td><b><?= $r['SoTK'] ?></b></td>
            <td><?= htmlspecialchars($r['HoTen']) ?></td>
            <td><?= $r['CCCD'] ?></td>
            <td><?= $r['SoDienThoai'] ?></td>
            <td><?= $r['LoaiTK'] ?></td>
            <td><b><?= number_format($r['SoDu']) ?></b></td>
            <td><span class="<?= $r['TrangThai']=='HoatDong'?'badge-ok':'badge-lock' ?>"><?= $r['TrangThai'] ?></span></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>Lich su Giao dich Gan Nhat</h3>
    <table>
        <tr>
            <th>Ma GD</th><th>Loai GD</th><th>TK Gui</th><th>TK Nhan</th><th>So Tien</th><th>Phi GD</th><th>Thoi Gian</th><th>Noi Dung</th>
        </tr>
        <?php while ($g = $dsGD->fetch_assoc()): ?>
        <tr>
            <td><?= $g['MaGD'] ?></td>
            <td><b><?= $g['LoaiGD'] ?></b></td>
            <td><?= $g['SoTKGui'] ?: '-' ?></td>
            <td><?= $g['SoTKNhan'] ?: '-' ?></td>
            <td><?= number_format($g['SoTien']) ?></td>
            <td><?= number_format($g['PhiGD']) ?></td>
            <td><?= $g['NgayGD'] ?></td>
            <td><?= htmlspecialchars($g['NoiDung']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
