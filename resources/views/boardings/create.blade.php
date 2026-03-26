<x-app-layout>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">

                <div class="bg-blue-600 p-8 text-white">
                    <h1 class="text-3xl font-black tracking-tight">Post a New Boarding Ad</h1>
                    <p class="text-blue-100 mt-2">නව බෝඩිං දැන්වීමක් ඇතුළත් කර පාරිභෝගිකයන් සොයාගන්න.</p>
                </div>

                <form action="{{ route('boarding.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Ad Title (දැන්වීමේ නම)</label>
                        <input type="text" name="title" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none" placeholder="Ex: Luxury Annex for Students in Nugegoda">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Monthly Price (මාසික කුලිය)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-4 text-gray-400 font-bold">Rs.</span>
                                <input type="number" name="price" required class="w-full p-4 pl-12 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="15,000">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Location (නගරය)</label>
                            <input type="text" name="location" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="Ex: Maharagama">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Suitable for (ගැළපෙන්නේ කාටද?)</label>
                            <select name="gender" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none appearance-none">
                                <option value="Anyone">Anyone (ඕනෑම අයෙකුට)</option>
                                <option value="Males Only">Males Only (පිරිමි අයට පමණි)</option>
                                <option value="Females Only">Females Only (ගැහැණු අයට පමණි)</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Contact Number (දුරකථන අංකය)</label>
                            <input type="text" name="contact" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="071 234 5678">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Description (වැඩි විස්තර)</label>
                        <textarea name="description" rows="4" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="Describe your room features..."></textarea>
                    </div>

                    <div class="p-8 border-2 border-dashed border-blue-100 rounded-2xl bg-blue-50/50 text-center">
                        <label class="block text-sm font-bold text-blue-800 uppercase mb-4 tracking-widest">Upload Boarding Photos</label>
                        <input type="file" name="images[]" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-8 file:rounded-full file:border-0 file:text-sm file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer transition">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300 text-lg uppercase tracking-widest">
                        POST MY AD NOW
                    </button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
