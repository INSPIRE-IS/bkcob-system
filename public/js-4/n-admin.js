var url =  "./net/controllers/";
$(document).ready(function(){
    var Compressor = window.Compressor;
});
    var noteModel = function()
    {
        var self = this;
        this.loadingText = ko.observable('Loading...');
        this.nSegments = ko.observableArray(segment);
        this.sel_seg = ko.observable('');
        this.segValue = ko.computed(function () {
            return self.sel_seg() && self.sel_seg().id;
        });
        this.segText =  ko.computed(function () {
            return self.sel_seg() && self.sel_seg().name;
        });
       this.nTitle = ko.observableArray(title);//ko.validatedObservable().extend({ required: { message: "Notification Title", params: true } }),
       this.eTitle = ko.observable('');
       this.sel_tit = ko.observable('');
       this.titValue = ko.computed(function () {
           return self.sel_tit() && self.sel_tit().id;
       });
       this.titText =  ko.computed(function () {
            self.eTitle(self.sel_tit().name);
           return self.sel_tit() && self.sel_tit().name;
       });

       this.nSubTitle = ko.validatedObservable().extend({ required: { message: "Notification Sub Title", params: true } }),//ko.observableArray(subtitle);//
       this.sel_sub = ko.observable('');

       this.subValue = ko.computed(function () {
           return self.sel_sub() && self.sel_sub().id;
       });
       this.subText =  ko.computed(function () {
           return self.sel_sub() && self.sel_sub().name;
       });
       this.MyDate= ko.observable(new Date());//
       this.log= ko.observable('');//new Date()
       this.logDate= function () {
            //self.log(this.log() + this.MyDate() + " : " + typeof(self.MyDate()) + "<br>");
            self.log(this.log() + this.MyDate());
       }
       this.MyDate.subscribe(function (date) {
            self.logDate();
       });
       this.MyTime = ko.observable('');
       //this.logTime = ko.observable();
       //this.logTime = ko.computed(function (date) {
           // self.logTime(self.MyTime());
       //});
       this.nMessage = ko.observable('');
       this.images = ko.observableArray([]);
       //this.image =  ko.computed(function () {
           //self.images(fileArray);
           //return;// self.images().src && self.images().name;
       //});
       this.file_icon = ko.observable();
       this.file_add = ko.observable();
       this.nrsvp = ko.observable(false);
       this.nlink = ko.observable('');
       this.fileSelect= function (elemet,event) {
            self.images([]);
            while(fileArray.length > 0) {
               console.log(fileArray.pop());
            }
            var files =  event.target.files;// FileList object;
            new Compressor(event.target.files[0], imageIcon);
            //self.file_icon(ico);
            new Compressor(event.target.files[0], imageAdd);
            //self.file_add(add);

            // Loop through the FileList and render image files as thumbnails.
            for (var i = 0, f; f = files[i]; i++) {

              // Only process image files.
              if (!f.type.match('image.*')) {
                continue;
              }

              var reader = new FileReader();

              // Closure to capture the file information.
              reader.onload = (function(theFile) {
                  return function(e) {
                      fileArray.push(new FileModel(escape(theFile.name),e.target.result));
                      self.images.push(new FileModel(escape(theFile.name),e.target.result));
                      //fileArray.assign(new FileModel(escape(theFile.name),e.target.result));
                  };
              })(f);
              // Read in the image file as a data URL.
              reader.readAsDataURL(f);
            }
        };

        this.resetp= function ()
        {
            sendEmail();
        };
        this.submit= function ()
        {
           // if ((self.nTitle.isValid()) && (self.nSubTitle.isValid())) {
                var img_nameO = fileArray.length != 0?fileArray[0].name:'';
                var img_srcO = fileArray.length != 0?fileArray[0].src:'';
                var icon_name = fileArray.length != 0?fileArray[1].name:'';
                var icon_image = fileArray.length != 0?fileArray[1].src:'';
                var add_name = fileArray.length != 0?fileArray[2].name:'';
                var add_image = fileArray.length != 0?fileArray[2].src:'';
                var file = fileArray.length != 0?fileArray:'';
                //self.fileAdd(file_ico);


                //self.fileAdd(self.file_add().result);
                //var img = $('#file').value;
               // return;

            let _token   = $('meta[name="csrf-token"]').attr('content');
            var note = {
                    id: '', // sendSegments
                    //segments: self.sel_seg().id,
                    title: self.sel_tit().id,
                    //subtitle: self.sel_sub().id,
                    titleName: self.sel_tit().name,
                    sub_title: self.nSubTitle(),
                    n_date: self.MyDate(),
                    n_time: self.MyTime(),
                    message: self.nMessage(),
                    iconName: icon_name,
                    iconImage: icon_image,
                    addName: add_name,
                    addImage: add_image,
                    url_link: self.nlink(),
                    send_rsvp: self.nrsvp(),
                    g_id: self.sel_seg().id,
                    g_name: self.sel_seg().name,
                    _token: _token,
                }
                self.sendSegments(note);
            //} else {
            //    doChecks.showAllMessages(true);
            //}
        };
        this.onClear = function(fileData){
            if(confirm('Are you sure?')){
              fileData.clear && fileData.clear();
            }
        };
        this.debug = function(){
            // window.noteModel = noteModel;
            console.log(ko.toJSON(self));
            debugger;
        };
        this.sendSegments = function(_note) {

            console.log(JSON.stringify(_note));
            //return;
            let _url = `notification`;
            $.ajax({
                url: _url,
                type: "GET",
                type: "POST",
                data: _note,
                beforeSend : function() { document.getElementById("overlay").style.display = "block"; },
                success: function (data) {
                    document.getElementById("overlay").style.display = "none";
                    if (!data.code) {
                        Toast('warning', 'toast-top-full-width', data.message,5000);
                    } else {
                        console.log(data.message);
                        Toast('info', 'toast-top-full-width', data.message,5000); // "Message sent to recipient/s " + JSON.parse()
                        setTimeout(()=>{self.cleanForm();},5000);
                    }
                },
                error: function (result) {
                    document.getElementById("overlay").style.display = "none";
                    console.log(result.responseText);
                    Toast('error', 'toast-bottom-full-width', '500 error check logs',5000);
                }
            });
        };
        this.cleanForm = function(){
        window.location.reload();
            /*
            self.nTitle(title);
            self.sel_seg('');
            self.sel_tit('');
            self.nSubTitle('');
            self.MyDate('');
            self.MyTime('');
            self.nMessage('');
            self.images([]);
            while(fileArray.length > 0) {
               console.log(fileArray.pop());
            }
            */
        };

    }
/*
    Toast('error', 'toast-bottom-full-width', 'This is positioned in the bottom full width. You can also style the icon any way you like.'),
    Toast('info', 'toast-top-full-width', 'top full width'),
    Toast('warning', 'toast-top-left', 'This is positioned in the top left. You can also style the icon any way you like.'),
    Toast('success', 'toast-top-right', 'top right'),
    Toast('warning', 'toast-bottom-right', 'bottom right'),
    Toast('error', 'toast-bottom-left', 'bottom left')
*/
function Toast(_type, _css, _msg, _timeout) {
    toastr.options.extendedTimeOut = _timeout; //1000;
    toastr.options.timeOut = 1000;
    toastr.options.fadeOut = 250;
    toastr.options.fadeIn = 250;
    toastr.options.positionClass = _css;
    toastr[_type](_msg);
}


    function enterF(event) {
        var x = event.which || event.keyCode;
        if (x == 13) {
            noteModel.submit();
        }
    }
    var segment = [
            { id: 0, name: "Select" },
            { id: 1, name: "Developer" },
            { id: 2, name: "Designer" },
            { id: 3, name: "Active" },
            { id: 4, name: "All" }
        ];
    var title = [
            { id: 0, name: "Select" },
            { id: 1, name: "News" },
            { id: 2, name: "Event" },
            { id: 3, name: "Webinar" }
        ];
    var subtitle = [
            { id: 0, name: "Select" },
            { id: 1, name: 'Click "OK" to view now, or view in notifications' }//,
            //{ id: 2, name: "two" },
            //{ id: 3, name: "three" }
        ];
    var fileArray = new Array();//[];//
    var file_ico = "" ;
    var imageIcon = {
          strict: true,
          checkOrientation: true,
          maxWidth: 30,
          maxHeight: 30,
          minWidth: 0,
          minHeight: 0,
          width: undefined,
          height: undefined,
          quality: 0.3,
          mimeType: 'image/png',
          convertSize: 5000000,
              success: function (result) {
                console.log('Output: ', result);
                //return result;
                file_ico = {'0':result};//URL.createObjectURL();
                fileAdd(file_ico);
              },
              error: function (err) {
                window.alert(err.message);
                return;
              }
    };
    var file_add = "";
    var imageAdd = {
          strict: true,
          checkOrientation: true,
          maxWidth: 300,
          maxHeight: 260,
          minWidth: 0,
          minHeight: 0,
          width: undefined,
          height: undefined,
          quality: 0.3,
          mimeType: 'image/png',
          convertSize: 5000000,
              success: function (result) {
                //console.log('Output: ', result);
                //return result;
                file_add =  {'0':result};//URL.createObjectURL();
                fileAdd(file_add);
              },
              error: function (err) {
                window.alert(err.message);
                return;
              }
    };
    var fileAdd= function (file) {
            var self = this;
            var files =  file;//event.target.files;// FileList object;

            // Loop through the FileList and render image files as thumbnails.
            for (var i = 0, f; f = files[i]; i++) {

              // Only process image files.
              if (!f.type.match('image.*')) {
                continue;
              }

              var reader = new FileReader();

              // Closure to capture the file information.
              reader.onload = (function(theFile) {
                  return function(e) {
                    //var obj = new FileModel(escape(theFile.name),e.target.result);
                      fileArray.push(new FileModel(escape(theFile.name),e.target.result));
                    //fileArray.assign(new FileModel(escape(theFile.name),e.target.result));
                  };
              })(f);
              // Read in the image file as a data URL.
              reader.readAsDataURL(f);
            }
        };
    var FileModel= function (name, src) {
        var self = this;
        this.name = name;
        this.src= src ;
    };

    ko.applyBindings( new noteModel);
    var doChecks = ko.validation.group(noteModel);
