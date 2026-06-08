from django.shortcuts import render, redirect
from .models import *
from django.contrib.auth.models import User
from django.contrib.auth import authenticate
from django.db.models import Q
# Create your views here.


def index(request):
    return render(request, "index.html")


def custReg(request):
    msg = ''
    if request.method == 'POST':
        name = request.POST['name']
        email = request.POST['email']
        phone = request.POST['phone']
        address = request.POST['address']
        password = request.POST['password']
        try:
            usr = User.objects.create_user(
                username=email, password=password, is_active=1)
            usr.save()
            par = Customer.objects.create(
                name=name, email=email, phone=phone, address=address, user=usr)
            par.save()
            msg = 'Registration Successful..'
            return render(request, 'custReg.html', {"msg": msg})
        except:
            msg = 'Username already registred..'
            return render(request, 'custReg.html', {"msg": msg})

    else:
        return render(request, 'custReg.html', {"msg": msg})


def login(request):
    msg = ''
    if request.method == 'POST':
        email = request.POST['email']
        password = request.POST['password']
        user = authenticate(username=email, password=password)
        if user is not None:
            if user.is_superuser:
                return redirect("/adminHome")
            elif user.is_staff:
                data = Auto.objects.get(email=email)
                request.session['id'] = data.id
                return redirect("/autoHome")
            else:
                data = Customer.objects.get(email=email)
                request.session['id'] = data.id
                return redirect("/custHome")
        else:
            msg = 'Please check the email..'
            return render(request, 'login.html', {"msg": msg})

    else:
        return render(request, 'login.html')


def autoReg(request):
    msg = ''
    if request.method == 'POST':
        name = request.POST['name']
        email = request.POST['email']
        phone = request.POST['phone']
        address = request.POST['address']
        password = request.POST['password']
        stand = request.POST['stand']
        img = request.FILES['proof']
        l1 = request.POST['l1']
        l2 = request.POST['l2']
        try:
            usr = User.objects.create_user(
                username=email, password=password, is_active=0, is_staff=1)
            usr.save()
            tut = Auto.objects.create(name=name, email=email, phone=phone, regNum=address,
                                       stand=stand, lat=l1, lon=l2, img=img, user=usr)
            tut.save()
            msg = 'Registration Succesful..'
        except:
            msg = 'Username already registred..'
    return render(request, 'autoReg.html', {"msg": msg})


def adminHome(request):
    return render(request, "adminHome.html")


def adminAuto(request):
    msg = ''
    data = Auto.objects.all()
    return render(request, 'adminAuto.html', {"data": data, "msg": msg})


def adminCust(request):
    data = Customer.objects.all()
    return render(request, "adminCust.html", {"data": data})


def adminApproveAuto(request):
    id = request.GET['id']
    status = request.GET['status']
    data = User.objects.get(id=id)
    data.is_active = status
    data.save()
    return redirect("/adminAuto")


def adminViewReview(request):
    data = Review.objects.all().order_by("-id")
    return render(request, "adminViewReview.html", {"data": data})


def custHome(request):
    return render(request, "custHome.html")


def custFindAuto(request):
    uid = request.session['id']
    cust = Customer.objects.get(id=uid)
    data = ''
    bokid = ''
    if request.POST:
        lat = request.POST["lat"]
        lon = request.POST["lon"]
        if Bookings.objects.filter(customer__id=uid,status='Pending').exists():
            bok = Bookings.objects.get(customer__id=uid,status='Pending')
            bok.lat = lat
            bok.lon = lon
        else:
            bok = Bookings.objects.create(customer=cust,lat=lat,lon=lon)
        bok.save()
        bokid = bok.id
        l11 = str(float(lat)+0.05)
        l12 = str(float(lat)-0.05)
        l21 = str(float(lon)+0.05)
        l22 = str(float(lon)-0.05)
        data = Auto.objects.filter(
            (Q(lon__gte=l22, lat__gte=l12) | Q(lon__lte=l21, lat__lte=l11)) & Q(user__is_active=1) & Q(standStatus="Available")).order_by("-id")
    ratings = {}
    for p in data:
        if Review.objects.filter(auto__id=p.id):
            from django.db.models import Avg
            rat = Review.objects.filter(
                auto__id=p.id).aggregate(Avg("rating"))
            ratings[p.id] = rat['rating__avg']
    print(ratings)
    return render(request, "custFindAuto.html", {"data": data, "ratings": ratings, "bokid":bokid})


def custBookAuto(request):
    uid = request.session['id']
    tid = request.GET['id']
    bokid = request.GET['bokid']

    bok = Bookings.objects.get(id=bokid)
    aut = Auto.objects.get(id=tid)

    bok.auto = aut
    bok.save()

    return redirect("/custBookings?msg=Sus")


def custBookings(request):
    id = request.session['id']
    msg = ''
    if 'msg' in request.GET:
        msg = 'Booking Successful'
    data = Bookings.objects.filter(customer__id=id).order_by("-id")
    return render(request, "custBookings.html", {"data": data, "msg": msg})

def custUpdateBok(request):
    id = request.GET['id']
    status = request.GET['status']
    bok = Bookings.objects.get(id=id)
    bok.status = status
    bok.save()
    return redirect("/custBookings")

def custMakePayment(request):
    uid = request.session['id']
    id = request.GET['id']
    data = Bookings.objects.get(id=id)
    if request.POST:
        data.status = "Payment Completed"
        data.save()
        return redirect("/custBookings")
    return render(request, "custMakePayment.html")

def custAddReview(request):
    id = request.session['id']
    cust = Customer.objects.get(id=id)
    data = Bookings.objects.filter(customer__id=id,status='Payment Completed')
    if request.POST:
        rating = request.POST['rate']
        review = request.POST['review']
        tid = request.POST['tid']
        tut = Auto.objects.get(id=tid)
        db = Review.objects.create(
            review=review, rating=rating, auto=tut, customer=cust)
        db.save()
    return render(request, "custAddReview.html", {"data": data})

def custViewRating(request):
    id = request.GET['id']
    data = Review.objects.filter(auto__id=id).order_by("-id")
    return render(request, "custViewRating.html", {"data": data})


def autoHome(request):
    uid = request.session['id']
    data = Auto.objects.get(id=uid)
    return render(request, "autoHome.html",{"data": data})

def autoUpdateStandStatus(request):
    status = request.GET['status']
    uid = request.session['id']
    data = Auto.objects.get(id=uid)
    data.standStatus = status
    data.save()
    return redirect("/autoHome")


def autoViewReq(request):
    id = request.session['id']
    msg = ''
    if 'msg' in request.GET:
        msg = 'Booking Successful'
    if 'err' in request.GET:
        msg = 'Invalid Date'
    data = Bookings.objects.filter(
        auto__id=id, status='Pending').order_by("-id")
    return render(request, "autoViewReq.html", {"data": data, "msg": msg})


def autoApproveReq(request):
    uid = request.session['id']
    id = request.GET['id']
    status = request.GET['status']
    bok = Bookings.objects.get(id=id)
    bok.status = status
    #//////////////////////////////////////////
    if status == "Approved":
        aut = Auto.objects.get(id=uid)
        from .calculates import travel_info
        clat = bok.lat
        clon = bok.lon
        alat = aut.lat
        alon = aut.lon
        distance, time = travel_info(clat,clon,alat,alon)
        print("================================================================")
        print(distance,"\n", time)
        print("================================================================")
        bok.estReachDist = distance
        bok.estReachTime = time
        aut.standStatus = "Unavailable"
        aut.save()
        #//////////////////////////////////////////
    bok.save()
    
    return redirect("/autoViewBok")


def autoViewBok(request):
    id = request.session['id']
    msg = ''
    if 'msg' in request.GET:
        msg = 'Booking Successful'
    data = Bookings.objects.filter(
        auto__id=id).order_by("-id")
    return render(request, "autoViewBok.html", {"data": data, "msg": msg})

def autoUpdateBok(request):
    id = request.GET['id']
    status = request.GET['status']
    bok = Bookings.objects.get(id=id)
    bok.status = status
    bok.save()
    if status == "Finished":
        return redirect(f"/autoAddPayment?id={id}")
    return redirect("/autoViewBok")

def autoAddPayment(request):
    id = request.GET['id']
    bok = Bookings.objects.get(id=id)
    if request.POST:
        rate = request.POST['rate']
        desc = request.POST['desc']
        bok.rate = rate
        bok.desc = desc
        bok.save()
        return redirect("/autoViewBok")
    return render(request, "autoAddPayment.html")

def autoViewReview(request):
    id = request.session['id']
    data = Review.objects.filter(auto__id=id).order_by("-id")
    return render(request, "autoViewReview.html", {"data": data})


