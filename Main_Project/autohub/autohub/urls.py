"""
URL configuration for autohub project.

The `urlpatterns` list routes URLs to views. For more information please see:
    https://docs.djangoproject.com/en/4.2/topics/http/urls/
Examples:
Function views
    1. Add an import:  from my_app import views
    2. Add a URL to urlpatterns:  path('', views.home, name='home')
Class-based views
    1. Add an import:  from other_app.views import Home
    2. Add a URL to urlpatterns:  path('', Home.as_view(), name='home')
Including another URLconf
    1. Import the include() function: from django.urls import include, path
    2. Add a URL to urlpatterns:  path('blog/', include('blog.urls'))
"""
from django.contrib import admin
from django.urls import path
from autoApp import views
urlpatterns = [
    path('admin/', admin.site.urls),
    path('', views.index),
    path('custReg', views.custReg),
    path('autoReg', views.autoReg),
    path('login/', views.login),







    path('adminHome', views.adminHome),
    path('adminCust', views.adminCust),
    path('adminAuto', views.adminAuto),
    path('adminApproveAuto', views.adminApproveAuto),
    path('adminViewReview', views.adminViewReview),







    path('autoHome', views.autoHome),
    path('autoUpdateStandStatus', views.autoUpdateStandStatus),
    path('autoViewReq', views.autoViewReq),
    path('autoApproveReq', views.autoApproveReq),
    path('autoViewBok', views.autoViewBok),
    path('autoUpdateBok', views.autoUpdateBok),
    path('autoAddPayment', views.autoAddPayment),
    path('autoViewReview', views.autoViewReview),













    path('custHome', views.custHome),
    path('custFindAuto', views.custFindAuto),
    path('custBookAuto', views.custBookAuto),
    path('custBookings', views.custBookings),
    path('custUpdateBok', views.custUpdateBok),
    path('custMakePayment', views.custMakePayment),
    path('custAddReview', views.custAddReview),
    path('custViewRating', views.custViewRating),














]
