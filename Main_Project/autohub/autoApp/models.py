from django.db import models
from django.contrib.auth.models import User
# Create your models here.


class Customer(models.Model):
    name = models.CharField(max_length=50)
    email = models.EmailField()
    phone = models.CharField(max_length=50)
    address = models.CharField(max_length=50)
    user = models.ForeignKey(User, on_delete=models.CASCADE)


class Auto(models.Model):
    name = models.CharField(max_length=50)
    email = models.EmailField()
    phone = models.CharField(max_length=50)
    regNum = models.CharField(max_length=50)
    stand = models.CharField(max_length=50)
    lat = models.CharField(max_length=50)
    lon = models.CharField(max_length=50)
    img = models.ImageField(upload_to='Proof')
    standStatus = models.CharField(max_length=50,default="Available", blank=True, null=True)
    user = models.ForeignKey(User, on_delete=models.CASCADE)


class Bookings(models.Model):
    date = models.DateTimeField(auto_now_add=True)
    customer = models.ForeignKey(Customer, on_delete=models.CASCADE)
    auto = models.ForeignKey(Auto, on_delete=models.CASCADE,null=True)
    lat = models.CharField(max_length=50,null=True)
    lon = models.CharField(max_length=50,null=True)
    estReachTime = models.CharField(max_length=50,null=True,default='-')
    estReachDist = models.CharField(max_length=50,null=True,default='-')
    status = models.CharField(max_length=20, null=True, default='Pending')
    rate = models.CharField(max_length=50,null=True,default='-')
    desc = models.CharField(max_length=50,null=True,default='-')


class Review(models.Model):
    date = models.DateField(auto_now_add=True)
    review = models.CharField(max_length=200)
    rating = models.IntegerField(null=True)
    auto = models.ForeignKey(Auto, on_delete=models.CASCADE)
    customer = models.ForeignKey(Customer, on_delete=models.CASCADE)
