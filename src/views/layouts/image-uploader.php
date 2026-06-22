<?php
/*
 * @var string $uploader_id   ID wrapper
 * @var string $input_name    Atribut 'name' untuk input
 * @var bool   $is_required Apakah input ini 'required'
 * @var string $initial_src   Path gambar awal
 * @var bool   $is_edit_mode  true atau false
 */
?>

<div class="file-upload-wrapper reusable-uploader" id="<?php echo htmlspecialchars($uploader_id); ?>">

    <input 
        type="file" 
        class="uploader-file-input" 
        name="<?php echo htmlspecialchars($input_name); ?>" 
        style="display: none;"
        accept="image/png, image/jpeg, image/webp" 
        <?php 
            if ($is_required && !$is_edit_mode) { echo 'required'; } 
        ?>
    />

    <div class="upload-area uploader-upload-area" style="cursor: pointer; <?php 
        if ($is_edit_mode && $initial_src !== '#') echo 'display: none;'; 
    ?>">
        <svg width="1em" height="1em"><path d="M7.33346 4.2766L7.33346 9.99976C7.33346 10.1838 7.48268 10.333 7.66675 10.333H8.33333C8.51741 10.333 8.66663 10.1838 8.66663 9.99976V4.2766L9.95936 5.56933C10.0895 5.69949 10.3006 5.69949 10.4307 5.56933L10.9021 5.09799C11.0322 4.96783 11.0322 4.7568 10.9021 4.62664L8.47139 2.19597C8.21107 1.93565 7.78901 1.93565 7.52869 2.19597L5.09803 4.62664C4.96787 4.7568 4.96787 4.96783 5.09803 5.09799L5.56937 5.56933C5.69953 5.69949 5.91056 5.69949 6.04072 5.56933L7.33346 4.2766ZM1.66748 11.9995L1.66748 8.99988C1.66748 8.81581 1.8167 8.66658 2.00077 8.66658H2.66736C2.85143 8.66658 3.00065 8.81581 3.00065 8.99988L3.00065 11.9995C3.00065 12.3677 3.29909 12.6661 3.66724 12.6661L12.3328 12.6661C12.701 12.6661 12.9994 12.3677 12.9994 11.9995V8.99988C12.9994 8.81581 13.1487 8.66658 13.3327 8.66658H13.9993C14.1834 8.66658 14.3326 8.81581 14.3326 8.99988V11.9995C14.3326 13.1039 13.4373 13.9993 12.3328 13.9993L3.66724 13.9993C2.5628 13.9993 1.66748 13.1039 1.66748 11.9995Z"> </path>
        </svg>
        <div class="upload-text">Unggah gambar</div>
    </div>

    <div id="image-preview-container" class="uploader-preview-container" style="<?php 
        echo 'width: 150px; height: 150px; border: 1px dashed #ccc; position: relative;';
        if ($is_edit_mode && $initial_src !== '#') {
            echo 'display: block;'; 
        } else {
            echo 'display: none;';
        } 
    ?>">
        <img id="image-preview" class="uploader-preview-image"
             src="<?php echo htmlspecialchars($initial_src); ?>" 
             alt="Preview Gambar">
        <div class="preview-overlay">
            <svg id="view-preview-btn" viewBox="0 0 16 16" width="1em" height="1em"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.604 9.092C13.896 8.63 14 8.251 14 8c0-.25-.104-.629-.396-1.092-.286-.454-.717-.934-1.274-1.373C11.213 4.653 9.677 4 8 4s-3.214.653-4.33 1.535c-.557.44-.988.92-1.274 1.373C2.104 7.37 2 7.749 2 8c0 .25.104.629.396 1.092.286.454.717.934 1.274 1.373C4.786 11.347 6.323 12 8 12s3.213-.653 4.33-1.535c.557-.44.988-.92 1.274-1.373zM8 13c3.866 0 7-3 7-5s-3.134-5-7-5-7 3-7 5 3.134 5 7 5z"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M8 10a2 2 0 100-4 2 2 0 000 4zm0 1a3 3 0 100-6 3 3 0 000 6z"></path></svg>
            <svg id="delete-preview-btn" viewBox="0 0 16 16" width="1em" height="1em"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 4H4v9a1 1 0 001 1h6a1 1 0 001-1V4zM3 3v10a2 2 0 002 2h6a2 2 0 002-2V3H3z"></path><path d="M2 3.5a.5.5 0 01.5-.5h11a.5.5 0 010 1h-11a.5.5 0 01-.5-.5zm4-2a.5.5 0 01.5-.5h3a.5.5 0 010 1h-3a.5.5 0 01-.5-.5zm0 5a.5.5 0 011 0v4a.5.5 0 01-1 0v-4zm3 0a.5.5 0 011 0v4a.5.5 0 01-1 0v-4z"></path></svg>
                                
        </div>
    </div>
    
    <span id="file-name-display" class="uploader-file-name"></span>

    <div class="modal-overlay uploader-modal-overlay">
        <div class="modal-content uploader-modal-content">
            <span class="modal-close uploader-modal-close">&times;</span>
            <img id="modal-image" class="uploader-modal-image" src="#" alt="Preview Gambar Penuh">
        </div>
    </div>

</div>