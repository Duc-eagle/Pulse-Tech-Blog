<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h3>Update a Category</h3>
    <form method="post" action="{{ route('categories.update', $category->id) }}" id="categoryForm" class="card">
        @csrf
        @method('PUT')
        <input type="hidden" name="id" value="{{ $category->id }}">
        <!-- Tên danh mục -->
        <div class="form-group">
            <label for="name">
                Tên danh mục <span class="required">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="VD: Lập trình, Trí tuệ nhân tạo"
                required
                value="{{ $category->name }}"
            >
        </div>

        <!-- Slug -->
        <div class="form-group">
            <label for="slug">
                Slug <span class="required">*</span>
            </label>
            <div class="input-group">
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    required
                    value="{{ $category->slug }}"
                >

            </div>

        </div>

        <!-- Mô tả -->
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea
                id="description"
                name="description"
                placeholder="Nhập mô tả chi tiết về danh mục này..."
                maxlength="500"
            >{{ $category->description }}</textarea>
        </div>

        <!-- Danh mục cha -->
{{--        <div class="form-group">--}}
{{--            <label for="parent_id">Danh mục cha</label>--}}
{{--            <select id="parent_id" name="parent_id">--}}
{{--                <option value="">-- Không có (Danh mục gốc) --</option>--}}
{{--                <optgroup label="Danh mục hiện có">--}}
{{--                    <option value="1">Lập trình</option>--}}
{{--                    <option value="2">Trí tuệ nhân tạo</option>--}}
{{--                    <option value="3">Phần cứng & Thiết bị</option>--}}
{{--                    <option value="4">Bảo mật</option>--}}
{{--                    <option value="5">Cloud & DevOps</option>--}}
{{--                    <option value="6">Mobile</option>--}}
{{--                    <option value="7">Web Development</option>--}}
{{--                    <option value="8">Data Science</option>--}}
{{--                    <option value="9">Blockchain & Crypto</option>--}}
{{--                    <option value="10">Tin tức công nghệ</option>--}}
{{--                </optgroup>--}}
{{--            </select>--}}
{{--            <span class="hint">Chọn danh mục cha nếu đây là danh mục con</span>--}}
{{--        </div>--}}

        <!-- Ảnh đại diện -->
{{--        <div class="form-group">--}}
{{--            <label>Ảnh đại diện</label>--}}

{{--            <div class="drop-zone" id="dropZone">--}}

{{--                <p>--}}
{{--                    <span class="highlight">Kéo thả ảnh vào đây</span> hoặc click để chọn--}}
{{--                </p>--}}

{{--            </div>--}}

{{--            <input type="file" id="imageInput" accept="image/*" class="hidden">--}}

{{--            <div class="preview-container" id="previewContainer">--}}
{{--                <p style="font-weight: 600; margin-bottom: 10px;">Preview:</p>--}}
{{--                <div class="preview-wrapper">--}}
{{--                    <img id="previewImage" class="preview-image">--}}
{{--                    <button type="button" class="remove-btn" id="removeImageBtn">✕</button>--}}
{{--                </div>--}}
{{--                <p class="image-info" id="imageInfo"></p>--}}
{{--            </div>--}}
{{--        </div>--}}

        Created At: <input type="datetime-local"  name="created_at" step="1" value="{{ $category->created_at }}"> <br>
        Updated At: <input type="datetime-local"  name="updated_at" step="1" value="{{ $category->updated_at }}"> <br>
        <!-- Buttons -->
        <div class="button-group">
            <button type="submit" class="btn btn-primary">
                Update
            </button>
{{--            <button type="button" class="btn btn-secondary" id="resetBtn">--}}
{{--                Reset--}}
{{--            </button>--}}
{{--            <button type="button" class="btn btn-gray" onclick="window.history.back()">--}}
{{--                Quay lại--}}
{{--            </button>--}}
        </div>
    </form>
</body>
</html>
