@echo off
REM Author: HAMAILI Ahmed-IMAD
kubectl -n allocation-app port-forward svc/allocation-web 8080:80
