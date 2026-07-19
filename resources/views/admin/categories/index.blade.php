@extends('layouts.admin')

@section('page_title', 'Manage Property Categories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Categories List (Left) -->
    <div class="lg:col-span-8 bg-white border border-slate-100 rounded-3xl p-6 shadow-md">
        <h3 class="font-bold text-lg text-slate-800 mb-6">Active Categories</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="pb-3">Category</th>
                        <th class="pb-3 px-3">Type</th>
                        <th class="pb-3 px-3">Sort Order</th>
                        <th class="pb-3 px-3">Listings Count</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500 text-base">
                                    @if($category->icon == 'building-office')
                                        <i class="fa-solid fa-building"></i>
                                    @elseif($category->icon == 'home')
                                        <i class="fa-solid fa-house"></i>
                                    @elseif($category->icon == 'briefcase')
                                        <i class="fa-solid fa-briefcase"></i>
                                    @else
                                        <i class="fa-solid fa-map"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800">{{ $category->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-light mt-0.5">{{ $category->slug }}</div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 uppercase text-2xs font-bold text-slate-500">{{ $category->type }}</td>
                            <td class="py-3.5 px-3 font-semibold">{{ $category->sort_order }}</td>
                            <td class="py-3.5 px-3 text-slate-400 font-light">
                                <span class="font-bold text-slate-750">{{ $category->properties()->count() }}</span> listings
                            </td>
                            <td class="py-3.5 text-right shrink-0">
                                <div class="flex justify-end gap-3.5">
                                    <!-- Edit Button (updates form details) -->
                                    <button onclick="editCategory({
                                        id: {{ $category->id }},
                                        name: '{{ addslashes($category->name) }}',
                                        type: '{{ $category->type }}',
                                        description: '{{ addslashes($category->description) }}',
                                        icon: '{{ $category->icon }}',
                                        image: '{{ $category->image }}',
                                        sort_order: {{ $category->sort_order }},
                                        is_active: {{ $category->is_active ? 1 : 0 }}
                                    })" class="text-emerald-600 hover:text-emerald-700 font-semibold text-xs flex items-center gap-1">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-700 font-semibold text-xs flex items-center gap-1">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 font-light">No categories created.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Form (Right) -->
    <div class="lg:col-span-4 bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-6">
        <h3 id="form-header" class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Create Category</h3>
        
        <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" id="method-field" name="_method" value="POST">

            <!-- Name -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Category Name</label>
                <input type="text" id="cat-name" name="name" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all placeholder:text-slate-400" placeholder="e.g. Duplex Villa">
            </div>

            <!-- Type -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Property Domain</label>
                <select id="cat-type" name="type" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    <option value="residential">Residential</option>
                    <option value="commercial">Commercial</option>
                    <option value="land">Plots &amp; Land</option>
                    <option value="agricultural">Agricultural</option>
                </select>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Description</label>
                <textarea id="cat-desc" name="description" rows="2" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all placeholder:text-slate-400" placeholder="A short description of this type."></textarea>
            </div>

            <!-- Icon -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Icon Type</label>
                <select id="cat-icon" name="icon" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    <option value="home">Home / Villa Icon</option>
                    <option value="building-office">Flat / Apartment Icon</option>
                    <option value="briefcase">Commercial Office Icon</option>
                    <option value="map">Plot / Land Icon</option>
                </select>
            </div>

            <!-- Featured Image Upload -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Featured Image</label>
                
                <!-- Thumbnail Preview Container -->
                <div id="cat-img-preview-container" class="w-full h-32 rounded-2xl bg-slate-50 border border-slate-200 overflow-hidden relative flex items-center justify-center hidden">
                    <img id="cat-img-preview" src="" alt="Category Preview" class="w-full h-full object-cover">
                    <button type="button" onclick="clearSelectedCategoryImage()" class="absolute top-2 right-2 p-1.5 bg-rose-600 hover:bg-rose-500 rounded-lg text-white text-xs font-bold transition-colors">
                        <i class="fa-solid fa-xmark"></i> Remove
                    </button>
                </div>
                
                <!-- Upload input & trigger label -->
                <input type="file" id="cat-image-file" name="image" accept="image/*" onchange="previewCategoryImage(this)" class="hidden">
                <label for="cat-image-file" id="cat-image-label" class="w-full py-3 rounded-xl border border-dashed border-slate-350 text-slate-550 hover:text-emerald-600 hover:border-emerald-500 text-center text-xs font-semibold cursor-pointer transition-colors block">
                    <i class="fa-solid fa-image mr-1.5"></i> Choose Category Image
                </label>
                <input type="hidden" name="remove_image" id="remove_image_input" value="0">
            </div>

            <!-- Sort Order -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Sort Order</label>
                <input type="number" id="cat-order" name="sort_order" required value="0" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>

            <!-- Active Status (Only for edit) -->
            <div id="active-group" class="hidden space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Status</label>
                <select id="cat-active" name="is_active" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-3">
                <button type="button" id="cancel-btn" onclick="resetForm()" class="hidden border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm transition-all w-1/2 text-center">
                    Cancel
                </button>
                <button type="submit" id="submit-btn" class="gradient-bg hover:shadow-emerald-500/10 shadow text-white font-bold py-2.5 rounded-xl transition-all gradient-hover text-sm flex-grow">
                    Create
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function editCategory(cat) {
        // Change Form Header and action
        document.getElementById('form-header').textContent = 'Edit Category';
        document.getElementById('category-form').action = `/admin/categories/${cat.id}`;
        document.getElementById('method-field').value = 'PATCH';

        // Set values
        document.getElementById('cat-name').value = cat.name;
        document.getElementById('cat-type').value = cat.type;
        document.getElementById('cat-desc').value = cat.description || '';
        document.getElementById('cat-icon').value = cat.icon || 'home';
        document.getElementById('cat-order').value = cat.sort_order;
        document.getElementById('cat-active').value = cat.is_active;

        // Image Preview & Upload fields
        document.getElementById('remove_image_input').value = '0';
        document.getElementById('cat-image-file').value = '';
        const previewImg = document.getElementById('cat-img-preview');
        const previewContainer = document.getElementById('cat-img-preview-container');
        const uploadLabel = document.getElementById('cat-image-label');

        if (cat.image) {
            previewImg.src = cat.image;
            previewContainer.classList.remove('hidden');
            uploadLabel.classList.add('hidden');
        } else {
            previewImg.src = '';
            previewContainer.classList.add('hidden');
            uploadLabel.classList.remove('hidden');
        }

        // Show inputs/buttons
        document.getElementById('active-group').classList.remove('hidden');
        document.getElementById('cancel-btn').classList.remove('hidden');
        document.getElementById('submit-btn').textContent = 'Save Changes';
    }

    function resetForm() {
        document.getElementById('form-header').textContent = 'Create Category';
        document.getElementById('category-form').action = "{{ route('admin.categories.store') }}";
        document.getElementById('method-field').value = 'POST';

        // Clear values
        document.getElementById('cat-name').value = '';
        document.getElementById('cat-type').value = 'residential';
        document.getElementById('cat-desc').value = '';
        document.getElementById('cat-icon').value = 'home';
        document.getElementById('cat-order').value = '0';
        
        // Reset image fields
        document.getElementById('remove_image_input').value = '0';
        document.getElementById('cat-image-file').value = '';
        document.getElementById('cat-img-preview').src = '';
        document.getElementById('cat-img-preview-container').classList.add('hidden');
        document.getElementById('cat-image-label').classList.remove('hidden');
        
        // Hide inputs/buttons
        document.getElementById('active-group').classList.add('hidden');
        document.getElementById('cancel-btn').classList.add('hidden');
        document.getElementById('submit-btn').textContent = 'Create';
    }

    function previewCategoryImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById('cat-img-preview');
                const previewContainer = document.getElementById('cat-img-preview-container');
                const uploadLabel = document.getElementById('cat-image-label');
                
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadLabel.classList.add('hidden');
                document.getElementById('remove_image_input').value = '0';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearSelectedCategoryImage() {
        document.getElementById('cat-image-file').value = '';
        document.getElementById('cat-img-preview').src = '';
        document.getElementById('cat-img-preview-container').classList.add('hidden');
        document.getElementById('cat-image-label').classList.remove('hidden');
        document.getElementById('remove_image_input').value = '1';
    }
</script>
@endsection
