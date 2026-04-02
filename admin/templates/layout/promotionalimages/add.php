<form id="" method="POST" action="templates/layout/promotionalimages/handle.php" enctype="multipart/form-data">                         
    <table>
        <tr>
            <td>Thứ tự ảnh</td>
            <td><input type="text" name="sort_order"></td>
        </tr>
        <tr>
            <td>Hình Ảnh</td>
            <td><input type="file" name="image"  multiple></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="add_images_promotional" value="Thêm Ảnh" class="click_button click_add">
            </td>
        </tr>
    </table>
</form>