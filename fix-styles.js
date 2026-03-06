const fs = require('fs');
['users/create.blade.php', 'users/edit.blade.php'].forEach(f => {
    let p = 'c:/Users/Tripcart/Documents/teste/resources/views/' + f;
    let c = fs.readFileSync(p, 'utf8');
    c = c.split('class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition"').join('class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"');
    c = c.split('class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition appearance-none"').join('class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"');
    c = c.split('class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2"').join('class="block font-medium text-sm text-gray-700"');
    fs.writeFileSync(p, c);
});
console.log('done replacing');
