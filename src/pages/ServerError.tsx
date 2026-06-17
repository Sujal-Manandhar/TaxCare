import { Link } from "react-router-dom";
import Layout from "@/components/layout/Layout";
import { Button } from "@/components/ui/button";
import { Home, RefreshCcw, AlertTriangle } from "lucide-react";

interface ServerErrorProps {
  error?: Error;
  resetErrorBoundary?: () => void;
}

const ServerError = ({ error, resetErrorBoundary }: ServerErrorProps) => {
  return (
    <Layout>
      <section className="section-padding bg-background min-h-[80vh] flex items-center">
        <div className="container-custom w-full">
          <div className="mx-auto max-w-2xl text-center">
            {/* 500 display */}
            <div className="relative mb-8 inline-block">
              <div className="text-[10rem] font-black leading-none text-destructive/10 select-none">
                500
              </div>
              <div className="absolute inset-0 flex items-center justify-center">
                <div className="text-center">
                  <div className="flex h-20 w-20 mx-auto items-center justify-center rounded-full bg-destructive shadow-xl">
                    <AlertTriangle className="h-10 w-10 text-destructive-foreground" />
                  </div>
                </div>
              </div>
            </div>

            <h1 className="mb-3 text-3xl font-bold text-foreground md:text-4xl">
              Oops! Something went wrong.
            </h1>
            <p className="mb-6 text-lg text-muted-foreground">
              We're experiencing an internal server error or unexpected glitch. Our team has been notified.
            </p>
            {error && (
              <div className="mb-8 p-4 rounded-md bg-muted text-left overflow-auto max-h-40 border border-border">
                <p className="text-sm font-mono text-destructive">{error.message}</p>
              </div>
            )}

            {/* Primary actions */}
            <div className="mb-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
              <Button asChild size="lg" className="gap-2">
                <Link to="/">
                  <Home className="h-4 w-4" />
                  Back to Home
                </Link>
              </Button>
              {resetErrorBoundary && (
                <Button onClick={resetErrorBoundary} size="lg" variant="outline" className="gap-2">
                  <RefreshCcw className="h-4 w-4" />
                  Try Again
                </Button>
              )}
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default ServerError;
