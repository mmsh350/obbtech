$("#verifyNIN").on("click", function (event) {
    event.preventDefault();

    let data = new FormData(this.form);
    let validationInfo = document.getElementById("validation-info");
    let download = document.getElementById("download");
    $("#errorMsg").hide();

    var preloader = $('.page-loading');

    function showLoader() {
        preloader.addClass('active').show();
    }

    function hideLoader() {
        preloader.removeClass('active');
        setTimeout(function () {
            preloader.hide();
        }, 1000);
    }

    $.ajax({
        type: "post",
        url: "/user/nin-track-retrieve",
        dataType: "json",
        data,
        processData: false,
        contentType: false,
        cache: false,
        beforeSend: function () {
            showLoader();
            $("#downloadDiv").hide();
            $("#errorMsg").hide();
        },
        success: function (result) {
            hideLoader();

            if (result && result.data) {
                const responseData = result.data;
                const gender = responseData.gender || '';
                const genderIcon = gender.toLowerCase().startsWith('m') ? 'la-mars' : 'la-venus';

                // Flexible mapping
                const nin = responseData.nin || 'N/A';
                const firstName = responseData.firstname || '';
                const lastName = responseData.lastname || '';
                const middleName = responseData.middlename || '';
                const trackingId = responseData.trackingid || 'N/A';
                const photo = responseData.face || responseData.photo || responseData.image;

                // Address logic
                let resState = responseData.state || '';
                let resTown = responseData.town || '';
                let resAddress = responseData.address || '';

                validationInfo.innerHTML = `
                <div class="animate-fade-in space-y-8">
                    <!-- Identity Card -->
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-200/50">
                        <div class="bg-indigo-950 p-6 text-white text-left">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <h3 class="text-lg font-bold">NIN Tracking Record</h3>
                                </div>
                                <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-emerald-400 border border-emerald-500/30">
                                    Verified
                                </span>
                            </div>
                        </div>

                        <div class="p-8">
                            <div class="grid grid-cols-1 border-0 md:grid-cols-12 gap-8 items-start">
                                <!-- Photo Section -->
                                <div class="md:col-span-4 flex flex-col items-center">
                                    <div class="relative group">
                                        <div class="absolute -inset-2 bg-gradient-to-tr from-indigo-500 to-emerald-500 rounded-[2rem] opacity-20 blur-xl group-hover:opacity-30 transition-opacity"></div>
                                        <div class="relative overflow-hidden rounded-[1.8rem] border-4 border-white bg-slate-100 shadow-2xl w-48 h-48 flex items-center justify-center">
                                            <img src="data:image/jpeg;base64, ${photo}"
                                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                                 alt="Identity Photo"
                                                 onerror="this.src='/assets/images/placeholder-user.png'">
                                        </div>
                                    </div>
                                    <div class="mt-6 text-center">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Gender</p>
                                        <span class="mt-1 inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-600">
                                            <i class="las ${genderIcon}"></i>
                                            ${gender.toLowerCase().startsWith('m') ? 'Male' : 'Female'}
                                        </span>
                                    </div>
                                </div>

                                <!-- Information Details -->
                                <div class="md:col-span-8">
                                    <div class="grid grid-cols-1 border-0 sm:grid-cols-2 gap-x-8 gap-y-6 text-left">
                                        <div class="space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">National ID Number</p>
                                            <p class="font-mono text-lg font-black text-indigo-900 tracking-wider" id="nin_no">${nin}</p>
                                        </div>

                                        <div class="space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Full Legal Name</p>
                                            <p class="font-bold text-slate-800">${firstName} ${middleName} ${lastName}</p>
                                        </div>

                                        <div class="space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Tracking ID</p>
                                            <p class="font-bold text-slate-700">${trackingId}</p>
                                        </div>

                                        <div class="space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Registry Location</p>
                                            <p class="font-bold text-slate-700">${resState || 'N/A'} ${resTown ? '('+resTown+')' : ''}</p>
                                        </div>

                                        <div class="sm:col-span-2 space-y-1">
                                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Registered Address</p>
                                            <p class="text-xs font-bold text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100">
                                                ${resAddress || 'No address data provided'}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                `;

                $("#downloadDiv").removeClass("d-none").show().addClass("animate-fade-in");
                $(validationInfo).show();

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

            } else {
                $("#errorMsg").show().find("#message").html("Record Not Found");
                setTimeout(() => $("#errorMsg").fadeOut(), 5000);
            }
        },
        error: function (data) {
            hideLoader();
            const errors = data.responseJSON ? data.responseJSON.errors : { error: "Tracking Failed" };
            $.each(errors, function (key, value) {
                $("#errorMsg").show().find("#message").html(value);
            });
            setTimeout(() => $("#errorMsg").fadeOut(), 5000);
        },
    });
});

// Download Slips
const downloadSlip = (type, endpoint) => {
    let getNIN = $("#nin_no").html();
    if (!getNIN || getNIN === 'N/A') return;

    fetch(endpoint + getNIN, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
        },
    })
    .then(async (response) => {
        if (response.ok) {
            const contentDisposition = response.headers.get("Content-Disposition");
            let filename = `${type}_NIN_Slip.pdf`;
            if (contentDisposition && contentDisposition.indexOf("attachment") !== -1) {
                const filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                const matches = filenameRegex.exec(contentDisposition);
                if (matches != null && matches[1]) filename = matches[1].replace(/['"]/g, "");
            }
            const blob = await response.blob();
            return { blob, filename };
        } else {
            const data = await response.json();
            $.each(data.errors, (key, value) => {
                $("#errorMsg2").show().find("#message2").html(value);
            });
            setTimeout(() => $("#errorMsg2").hide(), 5000);
            throw new Error('Download failed');
        }
    })
    .then(({ blob, filename }) => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url; a.download = filename;
        document.body.appendChild(a); a.click(); a.remove();
        window.URL.revokeObjectURL(url);
    })
    .catch(console.error);
};

$("#regularSlip").on("click", () => downloadSlip('Regular', '/user/regularSlip/'));
$("#standardSlip").on("click", () => downloadSlip('Standard', '/user/standardSlip/'));
$("#premiumSlip").on("click", () => downloadSlip('Premium', '/user/premiumSlip/'));
