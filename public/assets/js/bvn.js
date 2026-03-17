$("#verifyBVN").on("click", function (event) {

    event.preventDefault();

    let data = new FormData(this.form);
    let validationInfo = document.getElementById("validation-info");
    let download = document.getElementById("download");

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
        url: "/user/bvn-retrieve",
        dataType: "json",
        data,
        processData: false,
        contentType: false,
        cache: false,
        beforeSend: function () {

            showLoader();
            $("#download").addClass("d-none");

        },
        success: function (result) {
            $("#loader").hide();
            hideLoader();

            const responseData = result.data;
            const userPhoto = responseData.base64Image || responseData.image;
            const phoneNo = responseData.phoneNumber1 || responseData.mobile;

            validationInfo.innerHTML = `
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-200/50">
                    <div class="bg-indigo-950 p-6 text-white">
                        <div class="flex items-center gap-4">
                            <div>
                                <h3 class="text-lg font-bold">Verification Successful</h3>
                                <p class="text-xs text-indigo-300 font-medium tracking-wider uppercase">Identity Records Verified</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid border-0 grid-cols-1 md:grid-cols-12 gap-8 items-start">
                            <div class="md:col-span-4 flex flex-col items-center">
                                <div class="relative group">
                                    <div class="absolute -inset-2 bg-gradient-to-tr from-indigo-500 to-emerald-500 rounded-[2rem] opacity-20 blur-xl group-hover:opacity-30 transition-opacity"></div>
                                    <div class="relative overflow-hidden rounded-[1.5rem] border-4 border-white shadow-2xl bg-slate-100">
                                        <img class="w-full aspect-square object-cover"
                                             src="data:image/jpeg;base64,${userPhoto}"
                                             alt="User Identification Photo"
                                             onerror="this.src='/assets/images/placeholder-user.png'">
                                    </div>
                                </div>
                                <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-widest text-emerald-600 ring-1 ring-emerald-600/20">
                                    <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Record Active
                                </div>
                            </div>

                            <div class="md:col-span-8">
                                <div class="grid border-0 grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Bank Verification Number</p>
                                        <p class="font-mono text-lg font-black text-indigo-900 tracking-wider" id="bvnno">${responseData.idNumber}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Phone Number</p>
                                        <p class="text-base font-bold text-slate-700">${phoneNo || 'Not Available'}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">First Name</p>
                                        <p class="text-base font-bold text-slate-700">${responseData.firstName}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Last Name</p>
                                        <p class="text-base font-bold text-slate-700">${responseData.lastName}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Middle Name</p>
                                        <p class="text-base font-bold text-slate-700">${responseData.middleName || '—'}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Gender</p>
                                        <span class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                            <i class="las ${responseData.gender === 'Male' ? 'la-mars' : 'la-venus'}"></i>
                                            ${responseData.gender}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Ensure visibility and add animation
            $("#validation-info")
                .removeClass("d-none invisible")
                .css("display", "block")
                .addClass("animate-fade-in");

            $("#download")
                .removeClass("d-none")
                .css("display", "block")
                .addClass("animate-fade-in");

            // Re-initialize Lucide if available
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        },
        error: function (data) {
            $("#loader").hide();
            $.each(data.responseJSON.errors, function (key, value) {
                $("#errorMsg").show();
                $("#message").html(value);
            });
            setTimeout(function () {
                $("#errorMsg").hide();
            }, 5000);
        },
    });
});

$("#freeSlip").on("click", function (event) {
    let getBVN = $("#bvnno").html();
    $.ajax({
        type: "get",
        url: "/user/standardBVN/" + getBVN,
        dataType: "json",
        processData: false,
        contentType: false,
        cache: false,
        success: function (response) {
            if (response.view) {
                var newWindow = window.open("", "_blank");
                newWindow.document.write(response.view);
                newWindow.document.close();
            } else {
                console.error("No view content received");
            }
        },
        error: function (data) {
            $.each(data.responseJSON.errors, function (key, value) {
                $("#errorMsg2").show();
                $("#message2").html(value);
            });
            setTimeout(function () {
                $("#errorMsg2").hide();
            }, 5000);
        },
    });
});

$("#paidSlip").on("click", function (event) {
    let getBVN = $("#bvnno").html();
    $.ajax({
        type: "get",
        url: "/user/premiumBVN/" + getBVN,
        dataType: "json",
        processData: false,
        contentType: false,
        cache: false,
        success: function (response) {
            if (response.view) {
                var newWindow = window.open("", "_blank");
                newWindow.document.write(response.view);
                newWindow.document.close();
            } else {
                console.error("No view content received");
            }
        },
        error: function (data) {
            $.each(data.responseJSON.errors, function (key, value) {
                $("#errorMsg2").show();
                $("#message2").html(value);
            });
            setTimeout(function () {
                $("#errorMsg2").hide();
            }, 5000);
        },
    });
});
$("#plasticSlip").on("click", function (event) {
    let getBVN = $("#bvnno").html();

    fetch("/user/plasticBVN/" + getBVN, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
        },
    })
        .then((response) => {
            if (response.ok) {
                // Extract filename from Content-Disposition header
                const contentDisposition = response.headers.get(
                    "Content-Disposition"
                );
                let filename = "document.pdf"; // Default filename if not found in headers
                if (
                    contentDisposition &&
                    contentDisposition.indexOf("attachment") !== -1
                ) {
                    const filenameRegex =
                        /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                    const matches = filenameRegex.exec(contentDisposition);
                    if (matches != null && matches[1]) {
                        filename = matches[1].replace(/['"]/g, "");
                    }
                }
                return response.blob().then((blob) => ({ blob, filename }));
            } else {
                return response.json().then((data) => {
                    // Handle errors
                    $.each(data.errors, function (key, value) {
                        $("#errorMsg2").show();
                        $("#message2").html(value);
                    });
                    setTimeout(function () {
                        $("#errorMsg2").hide();
                    }, 5000);
                });
            }
        })
        .then(({ blob, filename }) => {
            if (blob) {
                // Create a link element, use it to download the blob with the extracted filename
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = filename; // Use the extracted filename
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            // Handle errors
            $.each(data.errors, function (key, value) {
                $("#errorMsg2").show();
                $("#message2").html(value);
            });
            setTimeout(function () {
                $("#errorMsg2").hide();
            }, 5000);
        });
});
